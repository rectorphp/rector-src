<?php

declare(strict_types=1);

namespace Rector\DependencyInjection\PHPStan;

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;
use PHPStan\Node\AnonymousClassNode;

/**
 * PHPStan AnonymousClassVisitor swaps the anonymous class for a new AnonymousClassNode,
 * that loses the "namespacedName" set by the NameResolver and leaves the typed property uninitialized.
 *
 * Has to run after @see \PHPStan\Parser\AnonymousClassVisitor
 */
final class AnonymousClassNamespacedNameNodeVisitor extends NodeVisitorAbstract
{
    public function enterNode(Node $node): null
    {
        if ($node instanceof AnonymousClassNode) {
            $node->namespacedName = null;
        }

        return null;
    }
}
