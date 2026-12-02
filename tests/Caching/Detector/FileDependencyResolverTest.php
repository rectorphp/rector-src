<?php

declare(strict_types=1);

namespace Rector\Tests\Caching\Detector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Caching\Detector\FileDependencyResolver;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\Testing\TestingParser\TestingParser;

final class FileDependencyResolverTest extends AbstractLazyTestCase
{
    private FileDependencyResolver $fileDependencyResolver;

    private TestingParser $testingParser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fileDependencyResolver = $this->make(FileDependencyResolver::class);
        $this->testingParser = $this->make(TestingParser::class);
    }

    public function testParentClassFile(): void
    {
        $file = $this->testingParser->parseFilePathToFile(__DIR__ . '/Source/Dependency/ChildClassFixture.php');

        $this->assertSame(
            [realpath(__DIR__ . '/Source/Dependency/ParentClassFixture.php')],
            $this->fileDependencyResolver->resolveDependentFilePaths($file)
        );
    }

    public function testTraitsOfParentAndNestedTraits(): void
    {
        $file = $this->testingParser->parseFilePathToFile(
            __DIR__ . '/Source/Dependency/ChildOfParentWithTraitFixture.php'
        );

        $this->assertEqualsCanonicalizing(
            [
                realpath(__DIR__ . '/Source/Dependency/ParentWithTraitFixture.php'),
                realpath(__DIR__ . '/Source/Dependency/SomeTraitFixture.php'),
                realpath(__DIR__ . '/Source/Dependency/NestedTraitFixture.php'),
            ],
            $this->fileDependencyResolver->resolveDependentFilePaths($file)
        );
    }

    /**
     * @return Iterator<string, array{string}>
     */
    public static function provideNonAncestorDependencies(): Iterator
    {
        yield 'class a method is called on' => [__DIR__ . '/Source/Dependency/MethodCallFixture.php'];
        yield 'class referenced only in PHPDoc' => [__DIR__ . '/Source/Dependency/PhpDocOnlyFixture.php'];
    }

    #[DataProvider('provideNonAncestorDependencies')]
    public function testReferencedClassAndItsAncestors(string $filePath): void
    {
        $file = $this->testingParser->parseFilePathToFile($filePath);

        $this->assertEqualsCanonicalizing(
            [
                realpath(__DIR__ . '/Source/Dependency/CalledClassFixture.php'),
                realpath(__DIR__ . '/Source/Dependency/ParentClassFixture.php'),
            ],
            $this->fileDependencyResolver->resolveDependentFilePaths($file)
        );
    }

    public function testNoAncestors(): void
    {
        $file = $this->testingParser->parseFilePathToFile(__DIR__ . '/Source/Dependency/ParentClassFixture.php');

        $this->assertSame([], $this->fileDependencyResolver->resolveDependentFilePaths($file));
    }

    public function testSkipStubOutsideDisk(): void
    {
        // \Stringable comes from a stub inside phpstan.phar
        $file = $this->testingParser->parseFilePathToFile(__DIR__ . '/Source/Dependency/StringableFixture.php');

        $this->assertSame([], $this->fileDependencyResolver->resolveDependentFilePaths($file));
    }
}
