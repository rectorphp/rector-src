<?php

declare(strict_types=1);

/**
 * Benchmark for removing the second name resolving pass in FileProcessor::parseFileNodes().
 *
 * The PHPStan RichParser already runs the NameResolver over the parsed stmts. FileProcessor ran
 * a second NameResolver traversal over the whole AST of every file. On already resolved nodes it
 * only added a self-referencing "resolvedName" attribute to every name and a new "namespacedName"
 * object to every unqualified function call and constant fetch, that every node clone copies.
 *
 * With a bare container (no rules registered) every file is unchanged, so the second pass is
 * the only difference between the two branches.
 *
 * Run on both branches to compare:
 *   php bench/duplicated_name_resolving_bench.php
 *
 * Reports CPU time (user+sys) and the memory held by the processed files; wall is noisy under load.
 */

use Rector\Application\FileProcessor;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\Configuration\ConfigurationFactory;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\Reflection\BetterReflection\SourceLocatorProvider\DynamicSourceLocatorProvider;
use Rector\ValueObject\Application\File;

require __DIR__ . '/../vendor/autoload.php';

const STATEMENTS = 100; // methods in the source file, sizes the traversal cost
const REPEAT = 30;      // files processed

// same as bin/rector.php, so the memory matches a real run
gc_disable();

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

$fileProcessor = $rectorConfig->make(FileProcessor::class);

/** @var CurrentFileProvider $currentFileProvider */
$currentFileProvider = $rectorConfig->make(CurrentFileProvider::class);

/** @var DynamicSourceLocatorProvider $dynamicSourceLocatorProvider */
$dynamicSourceLocatorProvider = $rectorConfig->make(DynamicSourceLocatorProvider::class);

/** @var ConfigurationFactory $configurationFactory */
$configurationFactory = $rectorConfig->make(ConfigurationFactory::class);

// a namespaced file with class names, function calls and constant fetches; no rule is registered so it stays unchanged
$source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\nuse DateTimeInterface;\nuse InvalidArgumentException;\n\nclass SomeClass\n{\n";
for ($i = 0; $i < STATEMENTS; ++$i) {
    $source .= "    public function method{$i}(DateTimeInterface \$value{$i}, ?\\Stringable \$name{$i} = null): string\n    {\n"
        . "        if (\$name{$i} === null) {\n            throw new InvalidArgumentException(sprintf('Missing %d', {$i}));\n        }\n\n"
        . "        return strtoupper(trim((string) \$name{$i})) . PHP_EOL . \$value{$i}->format(DATE_ATOM);\n    }\n\n";
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$dynamicSourceLocatorProvider->setFilePath($sourceFilePath);
$configuration = $configurationFactory->createForTests([$sourceFilePath]);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$run = static function () use ($fileProcessor, $currentFileProvider, $sourceFilePath, $configuration): File {
    // File is single-use (hydrateStmtsAndTokens rejects a second hydrate), so make a fresh one
    $file = new File($sourceFilePath, file_get_contents($sourceFilePath));
    $currentFileProvider->setFile($file);
    $fileProcessor->processFile($file, $configuration);

    return $file;
};

// warm up autoloading/reflection/scope caches once, excluded from timing
$run();

$memoryStart = memory_get_usage();
$cpuStart = $cpuSeconds();

// keep the files, to measure the memory their nodes hold
$files = [];
for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $files[] = $run();
}

$cpu = $cpuSeconds() - $cpuStart;
$memory = memory_get_usage() - $memoryStart;

@unlink($sourceFilePath);

printf('statements: %d, files processed: %d%s', STATEMENTS, count($files), PHP_EOL);
printf('CPU:    %.4f s  (%.3f ms/file)%s', $cpu, $cpu / REPEAT * 1_000, PHP_EOL);
printf('memory: %.1f MB  (%.3f MB/file)%s', $memory / 1024 / 1024, $memory / REPEAT / 1024 / 1024, PHP_EOL);
