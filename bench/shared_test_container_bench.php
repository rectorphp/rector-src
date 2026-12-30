<?php

declare(strict_types=1);

/**
 * Benchmark for the check of the shared test container in AbstractLazyTestCase::setUpBeforeClass().
 *
 * The check runs before every test class, and creates a new container if another one took over the static
 * PHPStan services. This bench runs the full test suite, the same way as "composer test", to see the price.
 *
 * Compare two checkouts, both with vendor installed. They run at the same time, so other load on the
 * machine affects both the same way. It takes about a minute, run it more times to see the noise:
 *   php bench/shared_test_container_bench.php /path/to/main /path/to/branch
 *
 * Without arguments, only the current checkout is measured.
 *
 * Reports CPU time (user+sys) of all workers and wall time. Needs /usr/bin/time.
 */

use Nette\Utils\FileSystem;

require __DIR__ . '/../vendor/autoload.php';

const WORKERS = 4; // per checkout, fixed to split test classes the same way on every machine

$directories = array_slice($argv, 1);
if ($directories === []) {
    $directories = [dirname(__DIR__)];
}

$processes = [];
$temporaryDirectories = [];

foreach ($directories as $key => $directory) {
    // separate, as tests keep their cache there
    $temporaryDirectories[$key] = sys_get_temp_dir() . '/rector-test-bench-' . bin2hex(random_bytes(4));
    FileSystem::createDir($temporaryDirectories[$key]);

    $command = ['/usr/bin/time', '-f', '%U %S %e', 'vendor/bin/fastunit', '-p', (string) WORKERS];
    $command = [...$command, 'tests', 'rules-tests', 'utils/phpstan/tests'];

    $output = ['file', $temporaryDirectories[$key] . '/output.txt', 'a'];
    $descriptors = [
        1 => $output,
        2 => $output,
    ];
    $environment = [
        ...getenv(),
        'TMPDIR' => $temporaryDirectories[$key],
    ];

    $processes[$key] = proc_open($command, $descriptors, $pipes, $directory, $environment);
}

foreach ($directories as $key => $directory) {
    // waits for the process to finish
    $exitCode = proc_close($processes[$key]);

    $lines = explode(PHP_EOL, trim(FileSystem::read($temporaryDirectories[$key] . '/output.txt')));
    FileSystem::delete($temporaryDirectories[$key]);

    [$user, $system, $wall] = array_map(floatval(...), explode(' ', (string) array_pop($lines)));

    printf('%s: CPU %.1f s, wall %.1f s, exit code %d%s', $directory, $user + $system, $wall, $exitCode, PHP_EOL);

    if ($exitCode !== 0) {
        echo implode(PHP_EOL, array_slice($lines, -30)) . PHP_EOL;
    }
}
