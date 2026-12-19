<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Cast\Array_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\NullsafePropertyFetch;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Foreach_;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;

final readonly class PropertyWriteonlyAnalyzer
{
    public function __construct(
        private BetterNodeFinder $betterNodeFinder,
        private NodeNameResolver $nodeNameResolver
    ) {
    }

    public function hasClassDynamicPropertyNames(Class_ $class): bool
    {
        return (bool) $this->betterNodeFinder->findFirst($class, function (Node $node): bool {
            if ($node instanceof FuncCall && $this->nodeNameResolver->isName(
                $node,
                'get_object_vars'
            ) && ! $node->isFirstClassCallable()) {
                $firstArg = $node->getArg('object', 0);
                if ($firstArg instanceof Arg && $this->isThisVariable($firstArg->value)) {
                    return true;
                }
            }

            // all properties are read by iterating or casting $this
            if (($node instanceof Foreach_ || $node instanceof Array_) && $this->isThisVariable($node->expr)) {
                return true;
            }

            if (! $node instanceof PropertyFetch && ! $node instanceof NullsafePropertyFetch) {
                return false;
            }

            // has dynamic name - could be anything
            return $node->name instanceof Expr;
        });
    }

    /**
     * The property fetches are always only assigned to, nothing else
     *
     * @param array<PropertyFetch|StaticPropertyFetch|NullsafePropertyFetch> $propertyFetches
     */
    public function arePropertyFetchesExclusivelyBeingAssignedTo(array $propertyFetches): bool
    {
        foreach ($propertyFetches as $propertyFetch) {
            if ((bool) $propertyFetch->getAttribute(AttributeKey::IS_MULTI_ASSIGN, false)) {
                return false;
            }

            if ((bool) $propertyFetch->getAttribute(AttributeKey::IS_ASSIGNED_TO, false)) {
                return false;
            }

            if ((bool) $propertyFetch->getAttribute(AttributeKey::IS_BEING_ASSIGNED, false)) {
                continue;
            }

            return false;
        }

        return true;
    }

    private function isThisVariable(Expr $expr): bool
    {
        return $expr instanceof Variable && $expr->name === 'this';
    }
}
