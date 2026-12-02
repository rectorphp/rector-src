<?php

declare(strict_types=1);

namespace Rector\Caching\Detector;

use Rector\Caching\Cache;
use Rector\Caching\Config\FileHashComputer;
use Rector\Caching\Enum\CacheKey;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\FileSystem\FilePathHelper;
use Rector\Util\FileHasher;

/**
 * Inspired by https://github.com/symplify/symplify/pull/90/files#diff-72041b2e1029a08930e13d79d298ef11
 *
 * @see \Rector\Tests\Caching\Detector\ChangedFilesDetectorTest
 */
final class ChangedFilesDetector
{
    /**
     * @var array<string, true>
     */
    private array $cacheableFiles = [];

    // scopes the per-file cache key to the active --only / --only-suffix / --filter selection (empty = full run)
    private string $scopeSuffix = '';

    /**
     * @var array<string, string>
     */
    private array $dependentFileHashes = [];

    private ?string $configurationCacheKey = null;

    /**
     * @var array{hash: string, rules: string[], sets: string[], skip: string[]}|null
     */
    private ?array $configurationSnapshot = null;

    public function __construct(
        private readonly FileHashComputer $fileHashComputer,
        private readonly Cache $cache,
        private readonly FileHasher $fileHasher,
        private readonly FilePathHelper $filePathHelper
    ) {
    }

    /**
     * @param string[] $onlyRules
     * @param string[] $filters
     */
    public function setActiveScope(array $onlyRules, ?string $onlySuffix, array $filters = []): void
    {
        // each selection gets its own cache key, so --only and full runs coexist without clearing or poisoning
        $this->scopeSuffix = ($onlyRules === [] && $onlySuffix === null && $filters === [])
            ? ''
            : '|only:' . implode(',', $onlyRules) . '|suffix:' . ($onlySuffix ?? '') . '|filter:' . implode(',', $filters);
    }

    /**
     * @param string[] $dependentFilePaths
     */
    public function cacheFile(string $filePath, array $dependentFilePaths = []): void
    {
        $filePathCacheKey = $this->getFilePathCacheKey($filePath);

        if (! isset($this->cacheableFiles[$filePathCacheKey])) {
            return;
        }

        $hash = $this->hashFile($filePath);
        if ($dependentFilePaths === []) {
            $this->cache->save($filePathCacheKey, CacheKey::FILE_HASH_KEY, $hash);
            return;
        }

        $dependencyHashes = [];
        foreach ($dependentFilePaths as $dependentFilePath) {
            $dependencyHashes[$this->cacheKeyPath($dependentFilePath)] = $this->hashDependentFile($dependentFilePath);
        }

        // one entry with both, so a warm run needs a single cache load per file
        $this->cache->save($filePathCacheKey, CacheKey::FILE_HASH_KEY, [
            'hash' => $hash,
            'dependencies' => $dependencyHashes,
        ]);
    }

    public function addCacheableFile(string $filePath): void
    {
        $filePathCacheKey = $this->getFilePathCacheKey($filePath);
        $this->cacheableFiles[$filePathCacheKey] = true;
    }

    public function hasFileChanged(string $filePath): bool
    {
        $filePathCacheKey = $this->getFilePathCacheKey($filePath);
        $cachedValue = $this->cache->load($filePathCacheKey, CacheKey::FILE_HASH_KEY);

        // a scoped (--only) run reuses the full-run cache: a file left clean by all rules stays
        // clean under a single rule too, and the content is still compared below
        if ($cachedValue === null && $this->scopeSuffix !== '') {
            $filePathCacheKey = $this->fileHasher->hash($this->cacheKeyPath($filePath));
            $cachedValue = $this->cache->load($filePathCacheKey, CacheKey::FILE_HASH_KEY);
        }

        if ($cachedValue !== null) {
            $cachedHash = is_array($cachedValue) ? ($cachedValue['hash'] ?? null) : $cachedValue;
            if ($this->hashFile($filePath) !== $cachedHash) {
                return true;
            }

            // the file is the same, but its parent, interface or trait might have changed
            return is_array($cachedValue) && $this->haveDependentFilesChanged($cachedValue['dependencies'] ?? []);
        }

        // we don't have a value to compare against. Be defensive and assume its changed
        return true;
    }

    public function invalidateFile(string $filePath): void
    {
        $fileInfoCacheKey = $this->getFilePathCacheKey($filePath);
        $this->cache->clean($fileInfoCacheKey);
        unset($this->cacheableFiles[$fileInfoCacheKey]);
    }

    public function clear(): void
    {
        $this->cache->clear();

        // keep the snapshot of the current run, so the next run can still detect a configuration change
        if ($this->configurationCacheKey !== null && $this->configurationSnapshot !== null) {
            $this->cache->save(
                $this->configurationCacheKey,
                CacheKey::CONFIGURATION_HASH_KEY,
                $this->configurationSnapshot
            );
        }
    }

    public function setFirstResolvedConfigFileInfo(string $filePath): void
    {
        // the first config is core to all → if it was changed, just invalidate it
        $configurationSnapshot = $this->createConfigurationSnapshot($filePath);
        $this->storeConfigurationDataHash($filePath, $configurationSnapshot);
    }

    private function haveDependentFilesChanged(mixed $dependencyHashes): bool
    {
        if (! is_array($dependencyHashes)) {
            return true;
        }

        foreach ($dependencyHashes as $dependentFilePath => $dependentFileHash) {
            if (! is_string($dependentFilePath) || ! is_file($dependentFilePath)) {
                return true;
            }

            if ($this->hashDependentFile($dependentFilePath) !== $dependentFileHash) {
                return true;
            }
        }

        return false;
    }

    /**
     * Many files depend on the same file, so its hash is computed once and reused for the rest of the run
     */
    private function hashDependentFile(string $filePath): string
    {
        // modification time and size are part of the key, so a file changed during the run is hashed again
        clearstatcache(true, $filePath);
        $memoKey = $filePath . '|' . filemtime($filePath) . '|' . filesize($filePath);

        return $this->dependentFileHashes[$memoKey] ??= $this->hashFile($filePath);
    }

    private function getFilePathCacheKey(string $filePath): string
    {
        return $this->fileHasher->hash($this->cacheKeyPath($filePath) . $this->scopeSuffix);
    }

    // relative to the project, so a cache built in one checkout is reused in another (worktree, CI, container mount)
    private function cacheKeyPath(string $filePath): string
    {
        return $this->filePathHelper->relativePath($this->filePathHelper->resolveRealPath($filePath));
    }

    private function hashFile(string $filePath): string
    {
        return $this->fileHasher->hashFiles([$this->filePathHelper->resolveRealPath($filePath)]);
    }

    /**
     * @return array{hash: string, rules: string[], sets: string[], skip: string[]}
     */
    private function createConfigurationSnapshot(string $filePath): array
    {
        $directionalParameters = SimpleParameterProvider::provideCacheDirectionalParameters();

        return [
            'hash' => $this->fileHashComputer->compute($filePath),
            'rules' => $this->hashEach($directionalParameters['rules']),
            'sets' => $this->hashEach($directionalParameters['sets']),
            'skip' => $this->hashEach($directionalParameters['skip']),
        ];
    }

    /**
     * @param array{hash: string, rules: string[], sets: string[], skip: string[]} $configurationSnapshot
     */
    private function storeConfigurationDataHash(string $filePath, array $configurationSnapshot): void
    {
        $key = CacheKey::CONFIGURATION_HASH_KEY . '_' . $this->getFilePathCacheKey($filePath);
        $oldCachedValue = $this->cache->load($key, CacheKey::CONFIGURATION_HASH_KEY);

        $this->configurationCacheKey = $key;
        $this->configurationSnapshot = $configurationSnapshot;

        $this->invalidateCacheIfConfigurationChanged($oldCachedValue, $configurationSnapshot);

        $this->cache->save($key, CacheKey::CONFIGURATION_HASH_KEY, $configurationSnapshot);
    }

    /**
     * @param array{hash: string, rules: string[], sets: string[], skip: string[]} $configurationSnapshot
     */
    private function invalidateCacheIfConfigurationChanged(mixed $oldCachedValue, array $configurationSnapshot): void
    {
        // first run, nothing to compare against
        if ($oldCachedValue === null) {
            return;
        }

        // legacy string format from an older Rector version → be safe and reset once
        if (! is_array($oldCachedValue)) {
            $this->clear();
            return;
        }

        if ($this->shouldInvalidateCache($oldCachedValue, $configurationSnapshot)) {
            // should be unique per getcwd()
            $this->clear();
        }
    }

    /**
     * @param array<string, mixed> $oldSnapshot
     * @param array{hash: string, rules: string[], sets: string[], skip: string[]} $newSnapshot
     */
    private function shouldInvalidateCache(array $oldSnapshot, array $newSnapshot): bool
    {
        // an output-affecting parameter changed (php version, import names, indent, configured rule value, ...)
        if (($oldSnapshot['hash'] ?? null) !== $newSnapshot['hash']) {
            return true;
        }

        // a rule or set was added → files clean so far may now be refactored
        if ($this->hasAddedEntry($oldSnapshot['rules'] ?? [], $newSnapshot['rules'])) {
            return true;
        }

        if ($this->hasAddedEntry($oldSnapshot['sets'] ?? [], $newSnapshot['sets'])) {
            return true;
        }

        // a skip was removed → previously skipped transformations may now apply
        return $this->hasAddedEntry($newSnapshot['skip'], $oldSnapshot['skip'] ?? []);
    }

    /**
     * Is there any entry present in $comparedEntries but missing from $baseEntries?
     * A non-array on either side means an unexpected shape, treated as changed to stay safe.
     */
    private function hasAddedEntry(mixed $baseEntries, mixed $comparedEntries): bool
    {
        if (! is_array($baseEntries) || ! is_array($comparedEntries)) {
            return true;
        }

        return array_any($comparedEntries, fn ($comparedEntry): bool => ! in_array($comparedEntry, $baseEntries, true));
    }

    /**
     * @param mixed[] $values
     * @return string[]
     */
    private function hashEach(array $values): array
    {
        return array_map(static fn (mixed $value): string => sha1(serialize($value)), array_values($values));
    }
}
