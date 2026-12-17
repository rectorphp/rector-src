<?php

declare(strict_types=1);

namespace Rector\Tests\PhpParser\Parser;

use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PhpParser\NodeFinder;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\PhpParser\Parser\RectorParser;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;

final class RectorParserTest extends AbstractLazyTestCase
{
    private RectorParser $rectorParser;

    private NodeNameResolver $nodeNameResolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rectorParser = $this->make(RectorParser::class);
        $this->nodeNameResolver = $this->make(NodeNameResolver::class);
    }

    public function testNamesAreResolvedOnParse(): void
    {
        $stmts = $this->rectorParser->parseString(<<<'CODE_SAMPLE'
<?php

namespace App;

final class SomeClass
{
    public function create(): object
    {
        return new class {
        };
    }
}
CODE_SAMPLE);

        $nodeFinder = new NodeFinder();

        /** @var Class_[] $classes */
        $classes = $nodeFinder->findInstanceOf($stmts, Class_::class);
        $this->assertCount(2, $classes);

        [$class, $anonymousClass] = $classes;

        $this->assertInstanceOf(Name::class, $class->namespacedName);
        $this->assertSame('App\SomeClass', $this->nodeNameResolver->getName($class));

        // the anonymous class has no name, but the property has to be initialized to be readable
        $this->assertTrue($anonymousClass->isAnonymous());
        $this->assertNull($anonymousClass->namespacedName);
    }
}
