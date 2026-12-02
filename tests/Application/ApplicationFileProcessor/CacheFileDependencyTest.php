<?php

declare(strict_types=1);

namespace Rector\Tests\Application\ApplicationFileProcessor;

use Iterator;
use Nette\Utils\FileSystem;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Application\ApplicationFileProcessor;
use Rector\Caching\Detector\ChangedFilesDetector;
use Rector\StaticReflection\DynamicSourceLocatorDecorator;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\ValueObject\Configuration;

/**
 * @see https://github.com/rectorphp/rector-src/issues/8493
 */
final class CacheFileDependencyTest extends AbstractLazyTestCase
{
    private ApplicationFileProcessor $applicationFileProcessor;

    private ChangedFilesDetector $changedFilesDetector;

    private string $temporaryDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        self::$rectorConfig = null;
        $this->bootFromConfigFiles([__DIR__ . '/config-parent-return-type.php']);

        $this->applicationFileProcessor = $this->make(ApplicationFileProcessor::class);
        $this->changedFilesDetector = $this->make(ChangedFilesDetector::class);

        $this->temporaryDirectory = sys_get_temp_dir() . '/_rector_cache_file_dependency_test_src';
    }

    protected function tearDown(): void
    {
        $this->changedFilesDetector->clear();
        FileSystem::delete($this->temporaryDirectory);

        // drop the registered temporary source paths, so later tests get a clean container
        self::$rectorConfig = null;
    }

    public function testChildIsReconsideredWhenParentChanges(): void
    {
        $parentFilePath = $this->temporaryDirectory . '/ParentClass.php';
        $childFilePath = $this->temporaryDirectory . '/ChildClass.php';

        // no return type in parent yet, so nothing to change in child
        FileSystem::write($parentFilePath, $this->createParentContents(''));
        FileSystem::write($childFilePath, $this->createChildContents());

        // as the process command does for a real run
        $this->make(DynamicSourceLocatorDecorator::class)->addPaths([$this->temporaryDirectory]);

        $this->applicationFileProcessor->processFiles(
            [$parentFilePath, $childFilePath],
            new Configuration(isDryRun: true)
        );

        $this->assertFalse($this->changedFilesDetector->hasFileChanged($childFilePath));

        // only the parent changes, the child must not be served from the cache
        FileSystem::write($parentFilePath, $this->createParentContents(': string'));

        $this->assertTrue($this->changedFilesDetector->hasFileChanged($childFilePath));
    }

    /**
     * @return Iterator<string, array{string, string, string}>
     */
    public static function provideNonAncestorDependencies(): Iterator
    {
        yield 'called method of another class' => [
            <<<'PHP'
                <?php

                namespace RectorCacheDependency;

                class Dependency
                {
                    public function get()
                    {
                        return 'value';
                    }
                }
                PHP
,
            <<<'PHP'
                <?php

                namespace RectorCacheDependency;

                class Dependency
                {
                    public function get(): string
                    {
                        return 'value';
                    }
                }
                PHP
,
            <<<'PHP'
                <?php

                namespace RectorCacheDependency;

                class Dependent
                {
                    public function run()
                    {
                        return (new Dependency())->get();
                    }
                }
                PHP
,
        ];

        yield 'class referenced only in PHPDoc' => [
            <<<'PHP'
                <?php

                namespace RectorCacheDependency;

                class Dependency
                {
                    public function get(): void
                    {
                    }
                }
                PHP
,
            <<<'PHP'
                <?php

                namespace RectorCacheDependency;

                class Dependency
                {
                    public function get(): string
                    {
                        return 'value';
                    }
                }
                PHP
,
            <<<'PHP'
                <?php

                namespace RectorCacheDependency;

                class Dependent
                {
                    /**
                     * @var Dependency
                     */
                    public $dependency;
                }
                PHP
,
        ];
    }

    #[DataProvider('provideNonAncestorDependencies')]
    public function testDependentIsReconsideredWhenNonAncestorDependencyChanges(
        string $dependencyContents,
        string $changedDependencyContents,
        string $dependentContents
    ): void {
        $dependencyFilePath = $this->temporaryDirectory . '/Dependency.php';
        $dependentFilePath = $this->temporaryDirectory . '/Dependent.php';

        FileSystem::write($dependencyFilePath, $dependencyContents);
        FileSystem::write($dependentFilePath, $dependentContents);

        $this->make(DynamicSourceLocatorDecorator::class)->addPaths([$this->temporaryDirectory]);

        $this->applicationFileProcessor->processFiles(
            [$dependencyFilePath, $dependentFilePath],
            new Configuration(isDryRun: true)
        );

        $this->assertFalse($this->changedFilesDetector->hasFileChanged($dependentFilePath));

        // only the dependency changes, the dependent must not be served from the cache
        FileSystem::write($dependencyFilePath, $changedDependencyContents);

        $this->assertTrue($this->changedFilesDetector->hasFileChanged($dependentFilePath));
    }

    private function createParentContents(string $returnType): string
    {
        return <<<PHP
            <?php

            namespace RectorCacheDependency;

            class ParentClass
            {
                public function run(){$returnType}
                {
                }
            }
            PHP;
    }

    private function createChildContents(): string
    {
        return <<<'PHP'
            <?php

            namespace RectorCacheDependency;

            class ChildClass extends ParentClass
            {
                public function run()
                {
                }
            }
            PHP;
    }
}
