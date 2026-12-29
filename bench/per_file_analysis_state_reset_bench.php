<?php

declare(strict_types=1);

/**
 * Benchmark for resetting the PHPStan per file analysis state after every processed file.
 *
 * PHPStan keeps results keyed by the nodes of the analysed file (TernaryHandler, MatchHandler,
 * ClosureTypeResolver, NonNullabilityHelper), and its FileAnalyser calls
 * NodeScopeResolver::resetPerFileAnalysisState() before every file. Rector calls NodeScopeResolver
 * directly, so ApplicationFileProcessor::processFiles() resets them once a file is done. Without that,
 * they pile up for the whole run and hold more memory.
 *
 * This bench processes generated files with many ternaries, matches and closures in a single process,
 * without any rule, so only the parsing and the scope are measured.
 *
 * Run on both branches to compare:
 *   php bench/per_file_analysis_state_reset_bench.php
 *
 * Reports CPU time (user+sys) and the memory growth, that must stay low.
 */

use Nette\Utils\FileSystem;
use Rector\Application\ApplicationFileProcessor;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\ValueObject\Configuration;

require __DIR__ . '/../vendor/autoload.php';

const FILES = 20;       // measured files, each with its own class name
const WARMUP_FILES = 2; // files excluded from the measured section
const METHODS = 20;     // methods per file, each with a ternary, a match and a closure

$workingDirectory = sys_get_temp_dir() . '/rector-per-file-state-bench-' . bin2hex(random_bytes(4));

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->cacheDirectory($workingDirectory . '/cache');
$rectorConfig->boot();

$applicationFileProcessor = $rectorConfig->make(ApplicationFileProcessor::class);

$createSource = static function (int $number): string {
    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass{$number}\n{\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<PHP
                public function method{$i}(?string \$name, int \$value): array
                {
                    \$label = \$name === null ? 'none' : strtoupper(\$name);
                    \$size = match (true) {
                        \$value > 100 => 'big',
                        \$value > 10 => 'medium',
                        default => 'small',
                    };

                    return array_map(function (string \$item) use (\$label): string {
                        return \$item . \$label;
                    }, [\$size, \$label]);
                }


            PHP;
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$filePaths = [];
for ($i = 0; $i < WARMUP_FILES + FILES; ++$i) {
    $filePaths[] = $workingDirectory . '/SomeClass' . $i . '.php';
    FileSystem::write($filePaths[$i], $createSource($i));
}

$configuration = new Configuration(isDryRun: true, showProgressBar: false);

$applicationFileProcessor->processFiles(array_slice($filePaths, 0, WARMUP_FILES), $configuration);

gc_collect_cycles();
$memoryStart = memory_get_usage();
$cpuStart = $cpuSeconds();

$processResult = $applicationFileProcessor->processFiles(array_slice($filePaths, WARMUP_FILES), $configuration);

$cpu = $cpuSeconds() - $cpuStart;

gc_collect_cycles();
$memory = memory_get_usage() - $memoryStart;

FileSystem::delete($workingDirectory);

printf('files: %d, methods per file: %d, errors: %d%s', FILES, METHODS, count($processResult->getSystemErrors()), PHP_EOL);
printf('CPU:  %.4f s  (%.2f ms/file)%s', $cpu, $cpu / FILES * 1000, PHP_EOL);
printf('memory growth: %.2f MB%s', $memory / 1024 / 1024, PHP_EOL);
