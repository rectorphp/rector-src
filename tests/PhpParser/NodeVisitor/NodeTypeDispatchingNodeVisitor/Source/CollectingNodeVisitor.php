<?php

declare(strict_types=1);

namespace Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor\Source;

use PhpParser\Node;
use Rector\Contract\PhpParser\NodeTypeDecoratingNodeVisitorInterface;

final readonly class CollectingNodeVisitor implements NodeTypeDecoratingNodeVisitorInterface
{
    /**
     * @param array<class-string<Node>> $nodeTypes
     */
    public function __construct(
        private string $name,
        private array $nodeTypes,
        private VisitedNodesCollector $visitedNodesCollector
    ) {
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return $this->nodeTypes;
    }

    /**
     * @param Node[] $nodes
     */
    public function beforeTraverse(array $nodes): null
    {
        $this->visitedNodesCollector->calls[] = $this->name . ' before';
        return null;
    }

    public function enterNode(Node $node): null
    {
        $this->visitedNodesCollector->calls[] = $this->name . ' enter ' . $node->getType();
        return null;
    }

    public function leaveNode(Node $node): null
    {
        $this->visitedNodesCollector->calls[] = $this->name . ' leave ' . $node->getType();
        return null;
    }

    /**
     * @param Node[] $nodes
     */
    public function afterTraverse(array $nodes): null
    {
        $this->visitedNodesCollector->calls[] = $this->name . ' after';
        return null;
    }
}
