<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeManipulator;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\PhpDocParser\Ast\PhpDoc\ParamTagValueNode;
use PHPStan\Type\ObjectType;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\BetterPhpDocParser\PhpDocManipulator\PhpDocTagRemover;
use Rector\Comments\NodeDocBlock\DocBlockUpdater;
use Rector\DeadCode\SideEffect\SideEffectNodeDetector;
use Rector\NodeCollector\NodeAnalyzer\ArrayCallableMethodMatcher;
use Rector\NodeCollector\ValueObject\ArrayCallable;
use Rector\NodeCollector\ValueObject\ArrayCallableDynamicMethod;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PHPStan\ScopeFetcher;

final readonly class PrivateMethodParamRemover
{
    public function __construct(
        private PhpDocTagRemover $phpDocTagRemover,
        private DocBlockUpdater $docBlockUpdater,
        private PhpDocInfoFactory $phpDocInfoFactory,
        private BetterNodeFinder $betterNodeFinder,
        private NodeNameResolver $nodeNameResolver,
        private NodeTypeResolver $nodeTypeResolver,
        private ArrayCallableMethodMatcher $arrayCallableMethodMatcher,
        private SideEffectNodeDetector $sideEffectNodeDetector,
    ) {
    }

    /**
     * @param array<int, Param> $paramsToRemove
     */
    public function removeParams(
        Class_ $class,
        ClassMethod $classMethod,
        array $paramsToRemove,
        bool $skipArgWithSideEffect = false
    ): bool {
        // early remove callers, to keep args in sync
        if (! $this->removeCallerArgs($class, $classMethod, $paramsToRemove, $skipArgWithSideEffect)) {
            return false;
        }

        foreach (array_keys($classMethod->params) as $key) {
            if (! isset($paramsToRemove[$key])) {
                continue;
            }

            unset($classMethod->params[$key]);
        }

        // reset param keys
        $classMethod->params = array_values($classMethod->params);

        $this->clearPhpDocInfo($classMethod, $paramsToRemove);

        return true;
    }

    /**
     * @param array<int, Param> $paramsToRemove
     */
    private function removeCallerArgs(
        Class_ $class,
        ClassMethod $classMethod,
        array $paramsToRemove,
        bool $skipArgWithSideEffect
    ): bool {
        $classMethods = $class->getMethods();
        if ($classMethods === []) {
            return false;
        }

        $methodName = $this->nodeNameResolver->getName($classMethod);
        if ($methodName === null) {
            return false;
        }

        // the code receiving the callable decides how many arguments it passes
        if ($this->isUsedAsArrayCallable($class, $classMethod)) {
            return false;
        }

        $keysArg = array_keys($paramsToRemove);

        $classObjectType = new ObjectType((string) $this->nodeNameResolver->getName($class));

        // a caller typed only by docblock keeps its args, so only trailing params can go without shifting them
        $isLeadingRemoval = $keysArg !== [] && min($keysArg) !== count($classMethod->params) - count($keysArg);
        if ($isLeadingRemoval && $this->hasDocblockOnlyCaller($class, $methodName, $classObjectType)) {
            return false;
        }

        $callers = [];
        foreach ($classMethods as $currentClassMethod) {
            /** @var MethodCall[]|StaticCall[] $callers */
            $callers = array_merge($callers, $this->resolveCallers($currentClassMethod, $methodName, $classObjectType));
        }

        foreach ($callers as $caller) {
            if ($caller->isPartialFunctionApplication()) {
                return false;
            }

            foreach ($caller->getArgs() as $key => $arg) {
                if ($arg->unpack) {
                    return false;
                }

                // the arg would not be evaluated anymore, e.g. array_shift($items)
                if ($skipArgWithSideEffect && in_array($key, $keysArg, true) && $this->hasSideEffect($arg->value)) {
                    return false;
                }

                // a named arg in its own param position behaves like a positional one
                if ($arg->name instanceof Identifier) {
                    if (isset($classMethod->params[$key]) && $this->nodeNameResolver->isName(
                        $classMethod->params[$key],
                        $arg->name->toString()
                    )) {
                        continue;
                    }

                    return false;
                }
            }
        }

        foreach ($callers as $caller) {
            $this->cleanupArgs($caller, $keysArg);
        }

        return true;
    }

    private function hasSideEffect(Expr $expr): bool
    {
        if ($this->betterNodeFinder->hasInstancesOf($expr, [
            Assign::class,
            AssignOp::class,
            AssignRef::class,
            PreInc::class,
            PostInc::class,
            PreDec::class,
            PostDec::class,
        ])) {
            return true;
        }

        return $this->sideEffectNodeDetector->detect($expr);
    }

    private function isUsedAsArrayCallable(Class_ $class, ClassMethod $classMethod): bool
    {
        $scope = ScopeFetcher::fetch($class);
        $methodName = $this->nodeNameResolver->getName($classMethod);

        /** @var Array_[] $arrays */
        $arrays = $this->betterNodeFinder->findInstanceOf($class, Array_::class);

        foreach ($arrays as $array) {
            $arrayCallable = $this->arrayCallableMethodMatcher->match($array, $scope, $methodName);
            if ($arrayCallable instanceof ArrayCallableDynamicMethod) {
                return true;
            }

            if (! $arrayCallable instanceof ArrayCallable) {
                continue;
            }

            if ($this->nodeNameResolver->isName($class, $arrayCallable->getClass())
                && $this->nodeNameResolver->isName($classMethod, $arrayCallable->getMethod())) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param int[] $keysArg
     */
    private function cleanupArgs(MethodCall|StaticCall $call, array $keysArg): void
    {
        $args = $call->getArgs();
        foreach (array_keys($args) as $key) {
            if (in_array($key, $keysArg, true)) {
                unset($args[$key]);
            }
        }

        // reset arg keys
        $call->args = array_values($args);
    }

    /**
     * @return MethodCall[]|StaticCall[]
     */
    private function resolveCallers(ClassMethod $classMethod, string $methodName, ObjectType $classObjectType): array
    {
        return $this->betterNodeFinder->find($classMethod, function (Node $subNode) use (
            $methodName,
            $classObjectType
        ): bool {
            if (! $subNode instanceof MethodCall && ! $subNode instanceof StaticCall) {
                return false;
            }

            $nodeToCheck = $subNode instanceof MethodCall
                ? $subNode->var
                : $subNode->class;

            if ($nodeToCheck instanceof Expr) {
                if (! $classObjectType->isSuperTypeOf($this->nodeTypeResolver->getNativeType($nodeToCheck))->yes()) {
                    return false;
                }
            } elseif (! $this->nodeTypeResolver->isObjectType($nodeToCheck, $classObjectType)) {
                return false;
            }

            return $this->nodeNameResolver->isName($subNode->name, $methodName);
        });
    }

    private function hasDocblockOnlyCaller(Class_ $class, string $methodName, ObjectType $classObjectType): bool
    {
        return (bool) $this->betterNodeFinder->findFirst($class, function (Node $subNode) use (
            $methodName,
            $classObjectType
        ): bool {
            if (! $subNode instanceof MethodCall && ! $subNode instanceof StaticCall) {
                return false;
            }

            if (! $this->nodeNameResolver->isName($subNode->name, $methodName)) {
                return false;
            }

            $nodeToCheck = $subNode instanceof MethodCall
                ? $subNode->var
                : $subNode->class;

            if (! $nodeToCheck instanceof Expr) {
                return false;
            }

            if ($classObjectType->isSuperTypeOf($this->nodeTypeResolver->getNativeType($nodeToCheck))->yes()) {
                return false;
            }

            return $this->nodeTypeResolver->isObjectType($nodeToCheck, $classObjectType);
        });
    }

    /**
     * @param array<int, Param> $paramsToRemove
     */
    private function clearPhpDocInfo(ClassMethod $classMethod, array $paramsToRemove): void
    {
        $phpDocInfo = $this->phpDocInfoFactory->createFromNodeOrEmpty($classMethod);
        $hasChanged = false;

        foreach ($paramsToRemove as $paramToRemove) {
            $parameterName = $this->nodeNameResolver->getName($paramToRemove->var);
            if ($parameterName === null) {
                continue;
            }

            $paramTagValueNode = $phpDocInfo->getParamTagValueByName($parameterName);
            if (! $paramTagValueNode instanceof ParamTagValueNode) {
                continue;
            }

            if ($paramTagValueNode->parameterName !== '$' . $parameterName) {
                continue;
            }

            $hasTagRemoved = $this->phpDocTagRemover->removeTagValueFromNode($phpDocInfo, $paramTagValueNode);
            if ($hasTagRemoved) {
                $hasChanged = true;
            }
        }

        if ($hasChanged) {
            $this->docBlockUpdater->updateRefactoredNodeWithPhpDocInfo($classMethod);
        }
    }
}
