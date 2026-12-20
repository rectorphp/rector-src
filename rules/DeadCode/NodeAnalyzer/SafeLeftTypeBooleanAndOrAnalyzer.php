<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Instanceof_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Expr\Variable;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Type\MixedType;
use Rector\NodeAnalyzer\ExprAnalyzer;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Reflection\ReflectionResolver;

final readonly class SafeLeftTypeBooleanAndOrAnalyzer
{
    public function __construct(
        private BetterNodeFinder $betterNodeFinder,
        private ExprAnalyzer $exprAnalyzer,
        private ReflectionResolver $reflectionResolver,
        private NodeTypeResolver $nodeTypeResolver,
        private NodeNameResolver $nodeNameResolver,
    ) {
    }

    public function isSafe(BooleanAnd|BooleanOr $booleanAnd): bool
    {
        $hasNonTypedFromParam = (bool) $this->betterNodeFinder->findFirst(
            $booleanAnd->left,
            fn (Node $node): bool => $node instanceof Variable && $this->exprAnalyzer->isNonTypedFromParam($node)
        );

        if ($hasNonTypedFromParam) {
            return false;
        }

        $hasPropertyFetchOrArrayDimFetch = (bool) $this->betterNodeFinder->findFirst(
            $booleanAnd->left,
            static fn (Node $node): bool => $node instanceof PropertyFetch || $node instanceof StaticPropertyFetch || $node instanceof ArrayDimFetch
        );

        // get type from Property and ArrayDimFetch is unreliable
        if ($hasPropertyFetchOrArrayDimFetch) {
            return false;
        }

        // skip trait this
        $classReflection = $this->reflectionResolver->resolveClassReflection($booleanAnd);
        if ($classReflection instanceof ClassReflection && $classReflection->isTrait()) {
            return ! $booleanAnd->left instanceof Instanceof_;
        }

        // skip this in a closure, which can be bound to another object
        if ($this->isThisInstanceofInClosure($booleanAnd)) {
            return false;
        }

        return ! (bool) $this->betterNodeFinder->findFirst(
            $booleanAnd->left,
            function (Node $node): bool {
                if (! $node instanceof CallLike) {
                    return false;
                }

                $nativeType = $this->nodeTypeResolver->getNativeType($node);
                if ($nativeType instanceof MixedType && ! $nativeType->isExplicitMixed()) {
                    return true;
                }

                return $this->isRememberedResultOfImpureCall($node);
            }
        );
    }

    private function isThisInstanceofInClosure(BooleanAnd|BooleanOr $booleanAnd): bool
    {
        $scope = $booleanAnd->getAttribute(AttributeKey::SCOPE);
        if (! $scope instanceof Scope || ! $scope->isInAnonymousFunction()) {
            return false;
        }

        return (bool) $this->betterNodeFinder->findFirst(
            $booleanAnd->left,
            fn (Node $node): bool => $node instanceof Instanceof_
                && $node->expr instanceof Variable
                && $this->nodeNameResolver->isName($node->expr, 'this')
        );
    }

    /**
     * The result of a call that is not pure is remembered until the object changes, which a call
     * that returns a value does not count as, so its type can be narrower than what it returns later
     */
    private function isRememberedResultOfImpureCall(CallLike $callLike): bool
    {
        if (! $callLike instanceof MethodCall && ! $callLike instanceof NullsafeMethodCall && ! $callLike instanceof StaticCall && ! $callLike instanceof FuncCall) {
            return false;
        }

        $functionLikeReflection = $this->reflectionResolver->resolveFunctionLikeReflectionFromCall($callLike);
        if ($functionLikeReflection === null) {
            return true;
        }

        if ($functionLikeReflection->hasSideEffects()->no()) {
            return false;
        }

        $callType = $this->nodeTypeResolver->getType($callLike);
        foreach ($functionLikeReflection->getVariants() as $parametersAcceptor) {
            if (! $callType->equals($parametersAcceptor->getReturnType())) {
                return true;
            }
        }

        return false;
    }
}
