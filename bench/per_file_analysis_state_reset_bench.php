<?php

declare(strict_types=1);

/**
 * Benchmark for resetting the PHPStan per file analysis state after every processed file.
 *
 * PHPStan keeps results keyed by the nodes of the analysed file (TernaryHandler, MatchHandler,
 * ClosureTypeResolver, NonNullabilityHelper), and its FileAnalyser calls
 * NodeScopeResolver::resetPerFileAnalysisState() before every file. Rector calls NodeScopeResolver
 * directly, so these results piled up for the whole run: more memory held, and slower lookups.
 *
 * The change calls the reset in ApplicationFileProcessor::processFiles(), once a file is done.
 *
 * This bench runs a cold single process `rector process --dry-run` on a real project, as the state
 * piles up per process: parallel workers are recycled, so they see little of it.
 *
 * Run on both branches to compare:
 *   php bench/per_file_analysis_state_reset_bench.php /path/to/project/src [runs=3]
 *
 * Rector runs from the closest parent directory with vendor/autoload.php, so the project classes autoload.
 *
 * Reports CPU time (user+sys) and peak RSS of the Rector process. The changed files fingerprint
 * must stay identical on both branches.
 */

use Nette\Utils\FileSystem;

require __DIR__ . '/../vendor/autoload.php';

$pathToProcess = realpath($argv[1] ?? '');
if ($pathToProcess === false) {
    fwrite(STDERR, "Usage: php bench/per_file_analysis_state_reset_bench.php /path/to/project/src [runs=3]\n");
    exit(1);
}

$projectDirectory = $pathToProcess;
while (! is_file($projectDirectory . '/vendor/autoload.php')) {
    if (dirname($projectDirectory) === $projectDirectory) {
        fwrite(STDERR, "No vendor/autoload.php found in or above {$pathToProcess}\n");
        exit(1);
    }

    $projectDirectory = dirname($projectDirectory);
}

$runs = (int) ($argv[2] ?? 3);

$workingDirectory = sys_get_temp_dir() . '/rector-per-file-state-bench-' . bin2hex(random_bytes(4));
$cacheDirectory = $workingDirectory . '/cache';
$configFilePath = $workingDirectory . '/rector.php';

FileSystem::write($configFilePath, sprintf(
    <<<'PHP'
<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([%s])
    ->withSkip(['*/Tests/*', '*/tests/*', '*/vendor/*', '*/Resources/*', '*/Fixture/*'])
    ->withCache(%s)
    ->withoutParallel()
    ->withPreparedSets(deadCode: true, codeQuality: true, typeDeclarations: true);
PHP
    ,
    var_export($pathToProcess, true),
    var_export($cacheDirectory, true)
));

$command = sprintf(
    'exec %s %s process --dry-run --config=%s --output-format=json --no-progress-bar',
    escapeshellarg(PHP_BINARY),
    escapeshellarg(__DIR__ . '/../bin/rector'),
    escapeshellarg($configFilePath)
);

$cpuSeconds = static fn (array $usage): float => $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
    + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;

printf("path: %s\nruns: %d\nphp:  %s\n\n", $pathToProcess, $runs, PHP_VERSION);

for ($run = 1; $run <= $runs; ++$run) {
    FileSystem::delete($cacheDirectory);

    $cpuBefore = getrusage(1);
    $process = proc_open($command, [
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes, $projectDirectory);
    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);

    $pid = proc_get_status($process)['pid'];
    $peakRss = 0;
    $output = '';

    while (proc_get_status($process)['running']) {
        $output .= stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);

        $peakRss = max($peakRss, (int) shell_exec('ps -o rss= -p ' . $pid));
        usleep(250_000);
    }

    $output .= stream_get_contents($pipes[1]);
    proc_close($process);
    $cpuAfter = getrusage(1);

    $json = json_decode(substr($output, (int) strpos($output, '{')), true);
    if (! is_array($json)) {
        fwrite(STDERR, "Rector did not return JSON output:\n" . substr($output, 0, 2000) . "\n");
        exit(1);
    }

    $changedFiles = array_column($json['file_diffs'] ?? [], 'file');
    sort($changedFiles);

    printf(
        "run %d: CPU %6.1f s | peak RSS %5d MiB | changed %d (%s) | errors %d\n",
        $run,
        $cpuSeconds($cpuAfter) - $cpuSeconds($cpuBefore),
        intdiv($peakRss, 1024),
        count($changedFiles),
        substr(md5(implode("\n", $changedFiles)), 0, 10),
        count($json['errors'] ?? [])
    );
}

FileSystem::delete($workingDirectory);
