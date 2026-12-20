<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\NodeManipulator;

use PhpParser\Node;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Expr\Yield_;
use PhpParser\Node\Expr\YieldFrom;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Return_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeNestingScope\ValueObject\ControlStructure;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Reflection\ClassModifierChecker;
use Rector\Reflection\ReflectionResolver;
use Rector\TypeDeclaration\NodeAnalyzer\NeverFuncCallAnalyzer;
use Rector\VendorLocker\NodeVendorLocker\ClassMethodReturnTypeOverrideGuard;

final readonly class AddNeverReturnType
{
    public function __construct(
        private ClassMethodReturnTypeOverrideGuard $classMethodReturnTypeOverrideGuard,
        private ClassModifierChecker $classModifierChecker,
        private BetterNodeFinder $betterNodeFinder,
        private NeverFuncCallAnalyzer $neverFuncCallAnalyzer,
        private NodeNameResolver $nodeNameResolver,
        private ReflectionResolver $reflectionResolver
    ) {
    }

    /**
     * @template TFunctionLike of ClassMethod|Function_|Closure
     * @param TFunctionLike $node
     * @return TFunctionLike|null
     */
    public function add(ClassMethod|Function_|Closure $node, Scope $scope): ClassMethod|Function_|Closure|null
    {
        if ($this->shouldSkip($node, $scope)) {
            return null;
        }

        $node->returnType = new Identifier('never');

        return $node;
    }

    private function shouldSkip(ClassMethod|Function_|Closure $node, Scope $scope): bool
    {
        // already has return type, and non-void
        // it can be "never" return itself, or other return type
        if ($node->returnType instanceof Node && ! $this->nodeNameResolver->isName($node->returnType, 'void')) {
            return true;
        }

        if ($this->hasReturnOrYields($node)) {
            return true;
        }

        if (! $this->hasNeverNodesOrNeverFuncCalls($node)) {
            return true;
        }

        if ($node instanceof ClassMethod && $this->classMethodReturnTypeOverrideGuard->shouldSkipClassMethod(
            $node,
            $scope
        )) {
            return true;
        }

        if ($node instanceof ClassMethod && $this->isPossiblyImplementedByChild($node)) {
            return true;
        }

        // closure and function cannot be overridden, so void can be replaced
        if (! $node->returnType instanceof Node || $node instanceof Closure || $node instanceof Function_) {
            return false;
        }

        // skip as most likely intentional
        return ! $this->classModifierChecker->isInsideFinalClass($node) && $this->nodeNameResolver->isName(
            $node->returnType,
            'void'
        );
    }

    /**
     * A lone throw is often a placeholder, that child class replaces with real return
     */
    private function isPossiblyImplementedByChild(ClassMethod $classMethod): bool
    {
        if ($classMethod->isPrivate() || $classMethod->isFinal()) {
            return false;
        }

        $stmts = (array) $classMethod->stmts;
        if (count($stmts) !== 1) {
            return false;
        }

        $onlyStmt = $stmts[0];
        if (! $onlyStmt instanceof Expression || ! $onlyStmt->expr instanceof Throw_) {
            return false;
        }

        $classReflection = $this->reflectionResolver->resolveClassReflection($classMethod);
        if (! $classReflection instanceof ClassReflection) {
            return false;
        }

        return ! $classReflection->isFinalByKeyword() && ! $classReflection->isAnonymous();
    }

    private function hasReturnOrYields(ClassMethod|Function_|Closure $node): bool
    {
        return $this->betterNodeFinder->hasInstancesOfInFunctionLikeScoped(
            $node,
            [Return_::class, Yield_::class, YieldFrom::class, ...ControlStructure::CONDITIONAL_NODE_SCOPE_TYPES]
        );
    }

    private function hasNeverNodesOrNeverFuncCalls(ClassMethod|Function_|Closure $node): bool
    {
        $hasNeverNodes = (bool) $this->betterNodeFinder->findFirstInFunctionLikeScoped(
            $node,
            fn (Node $subNode): bool => $subNode instanceof Expression && $subNode->expr instanceof Throw_
        );
        if ($hasNeverNodes) {
            return true;
        }

        return $this->neverFuncCallAnalyzer->hasNeverFuncCall($node);
    }
}
