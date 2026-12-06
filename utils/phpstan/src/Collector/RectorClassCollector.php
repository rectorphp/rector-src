<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Collector;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Collectors\Collector;
use PHPStan\Node\InClassNode;
use Rector\Rector\AbstractRector;

/**
 * Collects files with a Rector rule class
 *
 * @implements Collector<InClassNode, true>
 */
final class RectorClassCollector implements Collector
{
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    /**
     * @param InClassNode $node
     */
    public function processNode(Node $node, Scope $scope): ?bool
    {
        if (! $node->getClassReflection()->is(AbstractRector::class)) {
            return null;
        }

        return true;
    }
}
