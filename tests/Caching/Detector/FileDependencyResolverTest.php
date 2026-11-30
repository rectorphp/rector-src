<?php

declare(strict_types=1);

namespace Rector\Tests\Caching\Detector;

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
