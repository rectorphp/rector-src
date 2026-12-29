<?php

declare(strict_types=1);

namespace Rector\Tests\Console\ConsoleApplication;

use Entropy\Console\ConsoleApplication;
use Entropy\Console\Output\OutputPrinter;
use Iterator;
use Nette\Utils\Json;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Caching\Detector\ChangedFilesDetector;
use Rector\Config\RectorConfig;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Console\ExitCode;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use ReflectionProperty;

/**
 * Runs the console application in the current process, on a small project with its own rector.php
 */
final class ConsoleApplicationTest extends AbstractLazyTestCase
{
    private string $originalWorkingDirectory;

    /**
     * @var array<string, mixed>
     */
    private array $originalParameters = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalWorkingDirectory = (string) getcwd();
        $this->originalParameters = $this->parametersReflectionProperty()
            ->getValue();

        // start empty like a new process, the parameters are static and other tests set them too
        $this->parametersReflectionProperty()
            ->setValue(null, []);
    }

    protected function tearDown(): void
    {
        chdir($this->originalWorkingDirectory);

        $this->parametersReflectionProperty()
            ->setValue(null, $this->originalParameters);
    }

    /**
     * @param string[] $arguments
     */
    #[DataProvider('provideCommandSpellings')]
    public function testCommandSpellings(array $arguments): void
    {
        $rectorConfig = $this->createProjectContainer('no-changes');

        [$exitCode, $output] = $this->runApplication($rectorConfig, $arguments);

        $this->assertSame(ExitCode::SUCCESS, $exitCode);
        $this->assertSame([
            'totals' => [
                'changed_files' => 0,
                'errors' => 0,
            ],
        ], Json::decode($output, forceArrays: true));
    }

    /**
     * @return Iterator<string, array{string[]}>
     */
    public static function provideCommandSpellings(): Iterator
    {
        yield 'explicit command' => [['process', '--output-format', 'json', '--dry-run']];
        yield 'explicit command, equals sign' => [['process', '--output-format=json', '--dry-run']];
        yield 'explicit command, path' => [['process', 'src/some_file.php', '--output-format', 'json']];
        yield 'explicit command, path, equals sign' => [['process', 'src/some_file.php', '--output-format=json']];
        // without a path, as an unknown alias would be taken for one and the run would still pass
        yield 'command alias' => [['p', '--output-format=json', '--dry-run']];
        yield 'implicit command' => [['--output-format', 'json', '--dry-run']];
        yield 'implicit command, equals sign' => [['--output-format=json', '--dry-run']];
        yield 'implicit command, path' => [['src/some_file.php', '--output-format', 'json']];
        yield 'implicit command, path, equals sign' => [['src/some_file.php', '--output-format=json']];
    }

    public function testHelp(): void
    {
        $rectorConfig = $this->createProjectContainer('no-changes');
        $outputPrinter = $rectorConfig->make(OutputPrinter::class);
        $outputPrinter->startRecording();

        [$exitCode] = $this->runApplication($rectorConfig, ['help']);

        $this->assertSame(ExitCode::SUCCESS, $exitCode);
        $this->assertStringContainsString('process', $outputPrinter->getRecordedOutput());
    }

    /**
     * @param string[] $onlyArguments
     */
    #[DataProvider('provideOnlyArguments')]
    public function testOnlyOption(array $onlyArguments): void
    {
        $rectorConfig = $this->createProjectContainer('only-option');

        [$exitCode, $output] = $this->runApplication(
            $rectorConfig,
            ['process', '--dry-run', '--output-format=json', ...$onlyArguments]
        );

        $this->assertSame(ExitCode::CHANGED_CODE, $exitCode);

        $result = Json::decode($output, forceArrays: true);
        $this->assertSame(['src/MultiRules.php'], $result['changed_files']);
        $this->assertSame(
            ['Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector'],
            $result['file_diffs'][0]['applied_rectors']
        );
    }

    /**
     * @return Iterator<string, array{string[]}>
     */
    public static function provideOnlyArguments(): Iterator
    {
        yield 'equals sign' => [['--only=Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector']];
        yield 'space' => [['--only', 'Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector']];
        yield 'double backslashes' => [
            ['--only=Rector\\\\DeadCode\\\\Rector\\\\ClassMethod\\\\RemoveUnusedPrivateMethodRector'],
        ];
    }

    public function testNoDiffsCountsFilesWithRemovedNodes(): void
    {
        $rectorConfig = $this->createProjectContainer('removed-node');
        $outputPrinter = $rectorConfig->make(OutputPrinter::class);
        $outputPrinter->startRecording();

        [$exitCode] = $this->runApplication($rectorConfig, ['process', '--dry-run', '--no-diffs']);

        $this->assertSame(ExitCode::CHANGED_CODE, $exitCode);
        $this->assertSame(
            '[OK] 2 files would have been changed (dry-run) by Rector',
            trim($outputPrinter->getRecordedOutput())
        );
    }

    public function testNoDiffsInJsonListsOnlyChangedFiles(): void
    {
        $rectorConfig = $this->createProjectContainer('unchanged-files');

        [$exitCode, $output] = $this->runApplication(
            $rectorConfig,
            ['process', '--dry-run', '--no-diffs', '--output-format=json']
        );

        $this->assertSame(ExitCode::CHANGED_CODE, $exitCode);
        $this->assertSame([
            'totals' => [
                'changed_files' => 1,
                'errors' => 0,
            ],
            'changed_files' => ['src/RemoveAlwaysElse.php'],
        ], Json::decode($output, forceArrays: true));
    }

    public function testPolyfillPackageFromComposerJsonEnablesRule(): void
    {
        $rectorConfig = $this->createProjectContainer('polyfill-php80');

        [$exitCode, $output] = $this->runApplication($rectorConfig, ['process', '--dry-run', '--output-format=json']);

        $this->assertSame(ExitCode::CHANGED_CODE, $exitCode);

        $result = Json::decode($output, forceArrays: true);
        $this->assertSame(['src/SomeStartWith.php'], $result['changed_files']);
        $this->assertSame(
            ['Rector\Php80\Rector\Identical\StrStartsWithRector'],
            $result['file_diffs'][0]['applied_rectors']
        );
    }

    private function createProjectContainer(string $projectName): RectorConfig
    {
        chdir(__DIR__ . '/Source/' . $projectName);

        $rectorConfig = new LazyContainerFactory()
            ->create();
        $rectorConfig->import(getcwd() . '/rector.php');
        // the workers would be started with the PHPUnit binary, the parallel run is covered by RectorTest
        $rectorConfig->disableParallel();
        // own cache directory, so no file is skipped as already processed
        $rectorConfig->cacheDirectory(sys_get_temp_dir() . '/rector_console_application_test_' . getmypid());
        $rectorConfig->boot();

        $rectorConfig->make(ChangedFilesDetector::class)->clear();

        return $rectorConfig;
    }

    /**
     * @param string[] $arguments
     * @return array{int, string}
     */
    private function runApplication(RectorConfig $rectorConfig, array $arguments): array
    {
        $consoleApplication = $rectorConfig->make(ConsoleApplication::class);

        ob_start();
        $exitCode = $consoleApplication->run(['bin/rector', ...$arguments]);

        return [$exitCode, (string) ob_get_clean()];
    }

    private function parametersReflectionProperty(): ReflectionProperty
    {
        return new ReflectionProperty(SimpleParameterProvider::class, 'parameters');
    }
}
