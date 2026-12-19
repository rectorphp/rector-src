<?php

declare(strict_types=1);

/**
 * Benchmark for FileCacheStorage, one save and one load per processed file.
 *
 * Every entry has its own key, the same as in a real run, so each load reads a different file.
 *
 * Run on both branches to compare:
 *   php bench/file_cache_storage_bench.php
 *
 * Reports CPU time (user+sys) per entry, peak memory growth of the loads and size of the cache files.
 */

use Nette\Utils\FileSystem;
use Rector\Caching\Enum\CacheKey;
use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Symfony\Component\Filesystem\Filesystem as SymfonyFilesystem;

require __DIR__ . '/../vendor/autoload.php';

const ENTRIES = 5000;
const REPEAT = 10;

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// same shapes as ChangedFilesDetector::cacheFile() stores
$dependencies = [];
for ($i = 0; $i < 5; ++$i) {
    $dependencies['src/Some/Nested/Directory/Dependency' . $i . '.php'] = sha1('dependency' . $i);
}

$payloads = [
    'hash only' => sha1('content'),
    'hash + 5 dependencies' => [
        'hash' => sha1('content'),
        'dependencies' => $dependencies,
    ],
];

printf('FileCacheStorage benchmark, entries=%d repeat=%d%s', ENTRIES, REPEAT, PHP_EOL);

$rootDirectory = sys_get_temp_dir() . '/' . uniqid('file_cache_storage_bench_');

foreach ($payloads as $payloadName => $payload) {
    $directory = $rootDirectory . '/' . md5($payloadName);
    $fileCacheStorage = new FileCacheStorage($directory, new SymfonyFilesystem());

    $save = static function () use ($fileCacheStorage, $payload): void {
        for ($i = 0; $i < ENTRIES; ++$i) {
            $fileCacheStorage->save('key' . $i, CacheKey::FILE_HASH_KEY, $payload);
        }
    };

    $load = static function () use ($fileCacheStorage, $payload): void {
        for ($i = 0; $i < ENTRIES; ++$i) {
            if ($fileCacheStorage->load('key' . $i, CacheKey::FILE_HASH_KEY) !== $payload) {
                throw new RuntimeException('Loaded data differ from the saved ones');
            }
        }
    };

    // warm up, also creates the directories
    $save();

    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $save();
    }

    $saveCpu = $cpuSeconds() - $cpuStart;

    $load();
    memory_reset_peak_usage();
    $memoryStart = memory_get_usage();

    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $load();
    }

    $loadCpu = $cpuSeconds() - $cpuStart;
    $memoryGrowth = memory_get_peak_usage() - $memoryStart;

    $cacheFileSize = 0;
    $cacheFileCount = 0;
    $cacheFiles = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(
        $directory,
        FilesystemIterator::SKIP_DOTS
    ));
    foreach ($cacheFiles as $cacheFile) {
        $cacheFileSize += $cacheFile->getSize();
        ++$cacheFileCount;
    }

    $operations = ENTRIES * REPEAT;
    printf(
        '  %-22s  save=%.1f us  load=%.1f us  load memory=%.1f KB  file size=%d B%s',
        $payloadName,
        $saveCpu / $operations * 1_000_000,
        $loadCpu / $operations * 1_000_000,
        $memoryGrowth / 1024,
        $cacheFileSize / $cacheFileCount,
        PHP_EOL
    );
}

FileSystem::delete($rootDirectory);
