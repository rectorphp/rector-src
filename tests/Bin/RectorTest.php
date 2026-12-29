<?php

declare(strict_types=1);

namespace Rector\Tests\Bin;

use Iterator;
use Nette\Utils\FileSystem;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Rector\Console\ExitCode;
use Rector\Tests\Bin\Fixture\CacheWritingRector;
use Symfony\Component\Process\Process;

final class RectorTest extends TestCase
{
    /**
     * @return Iterator<string, array{command: string, expectedOutput: string}>
     */
    public static function outputProvider(): Iterator
    {
        yield 'Version' => [
            'command' => PHP_BINARY . ' bin/rector --version',
            'expectedOutput' => 'Rector @package_version@' . PHP_EOL,
        ];
        yield 'Exception with previous console output' => [
            'command' => PHP_BINARY . ' bin/rector -c tests/Bin/config/incorrect-phpstan-files.php',
            'expectedOutput' => PHP_EOL . " [ERROR] Unexpected item 'parameters › invalidParameters'." . PHP_EOL,
        ];
        yield 'Exception with previous console output in JSON format' => [
            'command' => PHP_BINARY . ' bin/rector -c tests/Bin/config/incorrect-phpstan-files.php --output-format json',
            'expectedOutput' => '{"fatal_errors":["Unexpected item \'parameters › invalidParameters\'."]}',
        ];
    }

    #[DataProvider('outputProvider')]
    public function testConsoleOutput(string $command, string $expectedOutput): void
    {
        $process = Process::fromShellCommandline($command);
        $process->run();
        $this->assertSame($expectedOutput, preg_replace('/ +/', ' ', $process->getOutput()), sprintf(
            'exit code %s, stderr: %s',
            $process->getExitCode() ?? 'not started',
            $process->getErrorOutput()
        ));
    }

    /**
     * @return Iterator<string, array{int, string[]}>
     */
    public static function provideParallelTimeouts(): Iterator
    {
        yield 'one timeout below the limit' => [0, [
            'Child process timed out after 1 seconds',
            'Some parallel jobs have not finished, results for 1 of 1 files are missing',
        ]];

        yield '49 errors followed by a timeout reach the limit' => [49, [
            ...array_fill(0, 49, "Syntax error, unexpected ';'"),
            'Child process timed out after 1 seconds',
            'Reached system errors count limit of 50, exiting...',
            'Some parallel jobs have not finished, results for 1 of 50 files are missing',
        ]];
    }

    /**
     * @param string[] $expectedMessages
     */
    #[DataProvider('provideParallelTimeouts')]
    public function testParallelTimeoutReportsErrorLimitOnlyWhenReached(
        int $previousErrorCount,
        array $expectedMessages
    ): void {
        if (PHP_OS_FAMILY === 'Windows') {
            // the worker runs in a wrapping cmd.exe, terminating it on timeout leaves the sleeping worker running
            $this->markTestSkipped('Terminating a timed out worker is not reliable on Windows');
        }

        $filePaths = [];
        for ($i = 5; $i < 5 + $previousErrorCount; ++$i) {
            $filePaths[] = __DIR__ . sprintf('/../../e2e/parallel-system-errors-limit/src/File%02d.php', $i);
        }

        // The syntax-error files are larger, so the single worker processes them before the timeout file.
        $filePaths[] = __DIR__ . '/Fixture/ParallelTimeout/Timeout.php';

        $process = new Process([
            PHP_BINARY,
            'bin/rector',
            '--config',
            __DIR__ . '/config/parallel-worker-timeout.php',
            '--dry-run',
            '--clear-cache',
            '--no-progress-bar',
            '--output-format=json',
            ...$filePaths,
        ]);
        $process->setTimeout(20);
        $process->run();

        $this->assertSame(1, $process->getExitCode(), $process->getOutput() . $process->getErrorOutput());
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame(count($expectedMessages), $result['totals']['errors']);
        $this->assertSame($expectedMessages, array_column($result['errors'], 'message'));
    }

    /**
     * The workers report the changed files to the main process, also when there are no diffs to print
     */
    public function testNoDiffsInParallelCountsFilesWithRemovedNodes(): void
    {
        $process = $this->runInParallelProject('removed-node', ['--no-diffs']);

        $this->assertSame(
            '[OK] 2 files would have been changed (dry-run) by Rector',
            trim($process->getOutput()),
            $process->getErrorOutput()
        );
        $this->assertSame(ExitCode::CHANGED_CODE, $process->getExitCode());
    }

    public function testNoDiffsInParallelJsonListsOnlyChangedFiles(): void
    {
        $process = $this->runInParallelProject('unchanged-files', ['--no-diffs', '--output-format=json']);

        $this->assertSame([
            'totals' => [
                'changed_files' => 1,
                'errors' => 0,
            ],
            'changed_files' => ['src/RemoveAlwaysElse.php'],
        ], json_decode($process->getOutput(), true), $process->getErrorOutput());
        $this->assertSame(ExitCode::CHANGED_CODE, $process->getExitCode());
    }

    public function testOnlyOptionInParallel(): void
    {
        $process = $this->runInParallelProject('only-option', [
            '--only=Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector',
            '--output-format=json',
        ]);

        $result = json_decode($process->getOutput(), true);
        $this->assertIsArray($result, $process->getOutput() . $process->getErrorOutput());
        $this->assertSame(['src/MultiRules.php'], $result['changed_files']);
        $this->assertSame(
            ['Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector'],
            $result['file_diffs'][0]['applied_rectors']
        );
        $this->assertSame(ExitCode::CHANGED_CODE, $process->getExitCode());
    }

    public function testWorkerStopsWhenMainProcessIsGoneBeforeAcceptingItsConnection(): void
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $this->markTestSkipped('Process pipes are not supported on Windows');
        }

        // the worker can connect, but nobody accepts the connection
        $server = stream_socket_server('tcp://127.0.0.1:0');
        $this->assertIsResource($server);
        $port = parse_url('tcp://' . stream_socket_get_name($server, false), PHP_URL_PORT);

        // without any input, the STDIN pipe of the worker is closed right away
        $process = new Process([
            PHP_BINARY,
            'bin/rector',
            'worker',
            '--config',
            __DIR__ . '/config/parallel-worker-timeout.php',
            '--port',
            (string) $port,
            '--identifier',
            'some_identifier',
        ]);
        $process->setTimeout(20);
        $process->run();

        fclose($server);

        $this->assertSame(0, $process->getExitCode(), $process->getOutput() . $process->getErrorOutput());
    }

    public function testClearCacheKeepsWhatARuleStoredWhileTheContainerWasBuilt(): void
    {
        $cacheDirectory = sys_get_temp_dir() . '/rector-clear-cache-test-' . bin2hex(random_bytes(6));
        FileSystem::write($cacheDirectory . '/stale-entry', 'stale');

        $process = new Process(
            [
                PHP_BINARY,
                'bin/rector',
                'process',
                '--config',
                __DIR__ . '/config/clear-cache.php',
                '--dry-run',
                '--clear-cache',
                '--no-progress-bar',
            ],
            env: [
                'RECTOR_CLEAR_CACHE_TEST_DIRECTORY' => $cacheDirectory,
            ],
        );
        $process->setTimeout(60);
        $process->run();

        try {
            $this->assertSame(0, $process->getExitCode(), $process->getOutput() . $process->getErrorOutput());

            // the cache from before the run is gone...
            $this->assertFileDoesNotExist($cacheDirectory . '/stale-entry');

            // ...but not what a rule stored while the container was built
            $this->assertFileExists($cacheDirectory . '/' . CacheWritingRector::MARKER_FILE_NAME);
        } finally {
            FileSystem::delete($cacheDirectory);
        }
    }

    public function testMissingContainerCacheDirectoryIsCreated(): void
    {
        $cacheDirectory = sys_get_temp_dir() . '/rector-container-cache-test-' . bin2hex(random_bytes(6));

        $process = new Process(
            [
                PHP_BINARY,
                'bin/rector',
                'process',
                '--config',
                __DIR__ . '/config/container-cache-directory.php',
                '--dry-run',
                '--no-progress-bar',
            ],
            env: [
                'RECTOR_CONTAINER_CACHE_TEST_DIRECTORY' => $cacheDirectory,
            ],
        );
        $process->setTimeout(60);
        $process->run();

        try {
            $this->assertSame(0, $process->getExitCode(), $process->getOutput() . $process->getErrorOutput());
            $this->assertDirectoryExists($cacheDirectory . '/container');
        } finally {
            FileSystem::delete($cacheDirectory);
        }
    }

    /**
     * Runs bin/rector in a project of ConsoleApplicationTest, with its rector.php and the parallel workers
     *
     * @param string[] $options
     */
    private function runInParallelProject(string $projectName, array $options): Process
    {
        $process = new Process(
            [PHP_BINARY, __DIR__ . '/../../bin/rector', 'process', '--dry-run', '--clear-cache', '--no-progress-bar', ...$options],
            __DIR__ . '/../Console/ConsoleApplication/Source/' . $projectName,
        );
        $process->setTimeout(60);
        $process->run();

        return $process;
    }
}
