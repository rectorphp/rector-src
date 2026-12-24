<?php

declare(strict_types=1);

namespace Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor\Source;

final class VisitedNodesCollector
{
    /**
     * @var string[]
     */
    public array $calls = [];
}
