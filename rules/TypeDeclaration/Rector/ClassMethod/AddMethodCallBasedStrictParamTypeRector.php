<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\Rector\ClassMethod;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PhpParser\NodeFinder\LocalMethodCallFinder;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\TypeDeclaration\NodeAnalyzer\CallTypesResolver;
use Rector\TypeDeclaration\NodeAnalyzer\ClassMethodParamTypeCompleter;
use Rector\TypeDeclarationDocblocks\PrivateMethodFlagger;

/**
 * @see \Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector\AddMethodCallBasedStrictParamTypeRectorTest
 */
final class AddMethodCallBasedStrictParamTypeRector extends AbstractRector
{
    private const int MAX_UNION_TYPES = 3;

    public function __construct(
        private readonly CallTypesResolver $callTypesResolver,
        private readonly ClassMethodParamTypeCompleter $classMethodParamTypeCompleter,
        private readonly LocalMethodCallFinder $localMethodCallFinder,
        private readonly PrivateMethodFlagger $privateMethodFlagger,
        private readonly BetterNodeFinder $betterNodeFinder
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Change private method param type to strict type, based on passed strict types',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
final class SomeClass
{
    public function run(int $value)
    {
        $this->resolve($value);
    }

    private function resolve($value)
    {
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
final class SomeClass
{
    public function run(int $value)
    {
        $this->resolve($value);
    }

    private function resolve(int $value)
    {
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
        $callableMethodNames = null;

        foreach ($node->getMethods() as $classMethod) {
            if ($classMethod->params === []) {
                continue;
            }

            if (! $this->privateMethodFlagger->isClassMethodPrivate($node, $classMethod)) {
                continue;
            }

            if ($classMethod->isPublic()) {
                continue;
            }

            $callableMethodNames ??= $this->resolveCallableMethodNames($node);
            if (isset($callableMethodNames[$classMethod->name->toLowerString()])) {
                continue;
            }

            $methodCalls = $this->localMethodCallFinder->match($node, $classMethod);
            $classMethodParameterTypes = $this->callTypesResolver->resolveStrictTypesFromCalls($methodCalls);

            $classMethod = $this->classMethodParamTypeCompleter->complete(
                $classMethod,
                $classMethodParameterTypes,
                self::MAX_UNION_TYPES
            );

            if ($classMethod instanceof ClassMethod) {
                $hasChanged = true;
            }
        }

        if ($hasChanged) {
            return $node;
        }

        return null;
    }

    /**
     * The args passed to a callable are unknown, e.g. array_map([$this, 'someMethod'], $items)
     * or array_map('self::someMethod', $items)
     *
     * @return array<string, true>
     */
    private function resolveCallableMethodNames(Class_ $class): array
    {
        $callableMethodNames = [];

        /** @var Array_[]|String_[] $nodes */
        $nodes = $this->betterNodeFinder->findInstancesOf($class->stmts, [Array_::class, String_::class]);

        foreach ($nodes as $node) {
            if ($node instanceof String_) {
                $position = strrpos($node->value, '::');
                if ($position !== false) {
                    $callableMethodNames[strtolower(substr($node->value, $position + 2))] = true;
                }

                continue;
            }

            if (count($node->items) !== 2) {
                continue;
            }

            $methodNameExpr = $node->items[1]?->value;
            if ($methodNameExpr instanceof String_) {
                $callableMethodNames[strtolower($methodNameExpr->value)] = true;
            }
        }

        return $callableMethodNames;
    }
}
