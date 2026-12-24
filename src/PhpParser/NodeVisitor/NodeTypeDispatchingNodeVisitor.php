<?php

declare(strict_types=1);

namespace Rector\PhpParser\NodeVisitor;

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;
use Rector\Contract\PhpParser\NodeTypeDecoratingNodeVisitorInterface;

/**
 * Runs decorating node visitors as a single visitor, each of them only on the node types it asks for.
 * The traverser itself would call every visitor twice on every node, mostly to do nothing.
 *
 * @see \Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor\NodeTypeDispatchingNodeVisitorTest
 */
final class NodeTypeDispatchingNodeVisitor extends NodeVisitorAbstract
{
    /**
     * @var array<class-string<Node>, NodeTypeDecoratingNodeVisitorInterface[]>
     */
    private array $nodeVisitorsByNodeClass = [];

    /**
     * @param NodeTypeDecoratingNodeVisitorInterface[] $nodeVisitors
     */
    public function __construct(
        private readonly array $nodeVisitors
    ) {
    }

    /**
     * @param Node[] $nodes
     */
    public function beforeTraverse(array $nodes): null
    {
        foreach ($this->nodeVisitors as $nodeVisitor) {
            $nodeVisitor->beforeTraverse($nodes);
        }

        return null;
    }

    public function enterNode(Node $node): null
    {
        foreach ($this->nodeVisitorsByNodeClass[$node::class] ??= $this->matchNodeVisitors($node) as $nodeVisitor) {
            $nodeVisitor->enterNode($node);
        }

        return null;
    }

    public function leaveNode(Node $node): null
    {
        $nodeVisitors = $this->nodeVisitorsByNodeClass[$node::class] ?? [];
        if ($nodeVisitors === []) {
            return null;
        }

        // same order as in the traverser
        foreach (array_reverse($nodeVisitors) as $nodeVisitor) {
            $nodeVisitor->leaveNode($node);
        }

        return null;
    }

    /**
     * @param Node[] $nodes
     */
    public function afterTraverse(array $nodes): null
    {
        foreach (array_reverse($this->nodeVisitors) as $nodeVisitor) {
            $nodeVisitor->afterTraverse($nodes);
        }

        return null;
    }

    /**
     * @return NodeTypeDecoratingNodeVisitorInterface[]
     */
    private function matchNodeVisitors(Node $node): array
    {
        return array_values(array_filter(
            $this->nodeVisitors,
            static fn (NodeTypeDecoratingNodeVisitorInterface $nodeVisitor): bool => array_any(
                $nodeVisitor->getNodeTypes(),
                static fn (string $nodeType): bool => $node instanceof $nodeType
            )
        ));
    }
}
