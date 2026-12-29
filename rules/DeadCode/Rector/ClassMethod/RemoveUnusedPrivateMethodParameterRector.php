<?php

declare(strict_types=1);

namespace Rector\DeadCode\Rector\ClassMethod;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Trait_;
use PHPStan\Reflection\ClassReflection;
use Rector\DeadCode\NodeCollector\UnusedParameterResolver;
use Rector\DeadCode\NodeManipulator\PrivateMethodParamRemover;
use Rector\Enum\ClassName;
use Rector\Php80\NodeAnalyzer\PhpAttributeAnalyzer;
use Rector\PhpParser\AstResolver;
use Rector\Rector\AbstractRector;
use Rector\Reflection\ReflectionResolver;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\RemoveUnusedPrivateMethodParameterRectorTest
 */
final class RemoveUnusedPrivateMethodParameterRector extends AbstractRector
{
    public function __construct(
        private readonly UnusedParameterResolver $unusedParameterResolver,
        private readonly PrivateMethodParamRemover $privateMethodParamRemover,
        private readonly PhpAttributeAnalyzer $phpAttributeAnalyzer,
        private readonly AstResolver $astResolver,
        private readonly ReflectionResolver $reflectionResolver,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Remove unused parameter, if not required by interface or parent class',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class SomeClass
{
    private function run($value, $value2)
    {
         $this->value = $value;
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
class SomeClass
{
    private function run($value)
    {
         $this->value = $value;
    }
}
CODE_SAMPLE
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        $hasChanged = false;

        foreach ($node->getMethods() as $classMethod) {
            if (! $classMethod->isPrivate()) {
                continue;
            }

            // called via reflection by nette/di
            if ($this->phpAttributeAnalyzer->hasPhpAttribute($classMethod, ClassName::NETTE_HOOK_ATTRIBUTE)) {
                continue;
            }

            // a trait's abstract method requires the same signature
            if ($this->isRequiredByAbstractTraitMethod($classMethod)) {
                continue;
            }

            $unusedParameters = $this->unusedParameterResolver->resolve($classMethod);
            if ($unusedParameters === []) {
                continue;
            }

            if ($this->privateMethodParamRemover->removeParams($node, $classMethod, $unusedParameters)) {
                $hasChanged = true;
            }
        }

        if ($hasChanged) {
            return $node;
        }

        return null;
    }

    private function isRequiredByAbstractTraitMethod(ClassMethod $classMethod): bool
    {
        $classReflection = $this->reflectionResolver->resolveClassReflection($classMethod);
        if (! $classReflection instanceof ClassReflection) {
            return false;
        }

        $methodName = $classMethod->name->toString();

        foreach ($this->astResolver->parseClassReflectionTraits($classReflection) as $trait) {
            if (! $trait instanceof Trait_) {
                continue;
            }

            foreach ($trait->getMethods() as $traitClassMethod) {
                if (! $traitClassMethod->isAbstract()) {
                    continue;
                }

                if ($traitClassMethod->name->toString() === $methodName) {
                    return true;
                }
            }
        }

        return false;
    }
}
