<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Type\MixedType;
use PHPStan\Type\NeverType;
use PHPStan\Type\TypeCombinator;
use Rector\Enum\ObjectReference;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\StaticTypeMapper\Resolver\ClassNameFromObjectTypeResolver;

final readonly class CallCollectionAnalyzer
{
    public function __construct(
        private NodeTypeResolver $nodeTypeResolver,
        private NodeNameResolver $nodeNameResolver
    ) {
    }

    /**
     * @param StaticCall[]|MethodCall[]|NullsafeMethodCall[] $calls
     */
    public function isExists(array $calls, string $classMethodName, string $className): bool
    {
        foreach ($calls as $call) {
            $callerRoot = $call instanceof StaticCall ? $call->class : $call->var;

            // the method can be called only on an object; drop null to resolve the object class
            $callerType = TypeCombinator::removeNull($this->nodeTypeResolver->getType($callerRoot));

            $callerTypeClassName = ClassNameFromObjectTypeResolver::resolve($callerType);
            if ($callerTypeClassName === null) {
                // the caller can still be the class, e.g. SomeClass&SomeInterface or SomeClass|AnotherClass,
                // or its scope is unreachable, e.g. behind mutual recursion, so the type resolves to never
                $isPossibleCaller = $callerType instanceof NeverType
                    || in_array($className, $callerType->getObjectClassNames(), true);

                if ($isPossibleCaller && $this->shouldSkip($call, $classMethodName)) {
                    return true;
                }

                // the caller can be another instance of this class, e.g. an item of an array without a value type
                if ($callerType instanceof MixedType && $call->name instanceof Identifier && $this->nodeNameResolver->isName(
                    $call->name,
                    $classMethodName
                )) {
                    return true;
                }

                continue;
            }

            if ($this->isSelfStatic($call) && $this->shouldSkip($call, $classMethodName)) {
                return true;
            }

            if ($callerTypeClassName !== $className) {
                continue;
            }

            if ($this->shouldSkip($call, $classMethodName)) {
                return true;
            }
        }

        return false;
    }

    private function isSelfStatic(MethodCall|StaticCall|NullsafeMethodCall $call): bool
    {
        return $call instanceof StaticCall && $call->class instanceof Name && in_array(
            $call->class->toString(),
            [ObjectReference::SELF, ObjectReference::STATIC],
            true
        );
    }

    private function shouldSkip(StaticCall|MethodCall|NullsafeMethodCall $call, string $classMethodName): bool
    {
        if (! $call->name instanceof Identifier) {
            return true;
        }

        // the method is used
        return $this->nodeNameResolver->isName($call->name, $classMethodName);
    }
}
