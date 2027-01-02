<?php

declare(strict_types=1);

namespace Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor;

use PhpParser\Node;
use PhpParser\Node\Expr\BinaryOp;
use PhpParser\Node\Expr\BinaryOp\Plus;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Return_;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use Rector\Contract\PhpParser\DecoratingNodeVisitorInterface;
use Rector\Contract\PhpParser\NodeTypeDecoratingNodeVisitorInterface;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\Testing\TestingParser\TestingParser;
use Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor\Source\CollectingNodeVisitor;
use Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor\Source\VisitedNodesCollector;

final class NodeTypeDispatchingNodeVisitorTest extends AbstractLazyTestCase
{
    public function testVisitorsAreCalledOnTheirNodesOnly(): void
    {
        $visitedNodesCollector = new VisitedNodesCollector();

        $function = new Function_('sum', [
            'stmts' => [new Return_(new Plus(new Variable('a'), new Variable('b')))],
        ]);

        $nodeTraverser = new NodeTraverser(new NodeTypeDispatchingNodeVisitor([
            new CollectingNodeVisitor('first', [FunctionLike::class, BinaryOp::class], $visitedNodesCollector),
            new CollectingNodeVisitor('second', [Plus::class], $visitedNodesCollector),
        ]));

        $nodeTraverser->traverse([$function]);

        $this->assertSame([
            'first before',
            'second before',
            'first enter Stmt_Function',
            'first enter Expr_BinaryOp_Plus',
            'second enter Expr_BinaryOp_Plus',
            'second leave Expr_BinaryOp_Plus',
            'first leave Expr_BinaryOp_Plus',
            'first leave Stmt_Function',
            'second after',
            'first after',
        ], $visitedNodesCollector->calls);
    }

    /**
     * A node type missing in getNodeTypes() means the attribute is silently not set
     */
    public function testCoreVisitorsAskForAllNodesTheyDecorate(): void
    {
        $nodeVisitors = array_values(array_filter(
            self::getContainer()->findByContract(DecoratingNodeVisitorInterface::class),
            static fn (object $nodeVisitor): bool => $nodeVisitor instanceof NodeTypeDecoratingNodeVisitorInterface
        ));

        $this->assertCount(12, $nodeVisitors);

        $fileNodes = $this->make(TestingParser::class)->parseFileToDecoratedNodes(
            __DIR__ . '/Source/decorated_nodes.php.inc'
        );

        $nodes = new NodeFinder()->findInstanceOf($fileNodes, Node::class);
        $attributesByNode = array_map($this->getScalarAttributes(...), $nodes);

        // now call each visitor on every node, there should be nothing more to decorate
        new NodeTraverser(...$nodeVisitors)->traverse($fileNodes);

        $missingAttributes = [];
        foreach ($nodes as $position => $node) {
            foreach ($this->getScalarAttributes($node) as $name => $value) {
                if ($value !== ($attributesByNode[$position][$name] ?? null)) {
                    $missingAttributes[] = sprintf('%s on %s, line %d', $name, $node->getType(), $node->getStartLine());
                }
            }
        }

        $this->assertSame([], $missingAttributes);
    }

    /**
     * @return array<string, mixed>
     */
    private function getScalarAttributes(Node $node): array
    {
        $attributes = array_filter($node->getAttributes(), static fn (mixed $value): bool => ! is_object($value));

        // set on stmts only
        if (! $node instanceof Stmt) {
            unset($attributes[AttributeKey::IS_IN_TRY_BLOCK]);
        }

        // holds nodes of the tree before cloning, compare the variable names only
        if (isset($attributes[AttributeKey::ASSIGNED_EXPRS_BY_VARIABLE_NAME])) {
            $attributes[AttributeKey::ASSIGNED_EXPRS_BY_VARIABLE_NAME] = array_keys(
                $attributes[AttributeKey::ASSIGNED_EXPRS_BY_VARIABLE_NAME]
            );
        }

        return $attributes;
    }
}
