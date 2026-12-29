<?php

declare(strict_types=1);

namespace Rector\DeadCode\Rector\ClassConst;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassConst;
use PhpParser\Node\Stmt\Enum_;
use PHPStan\Reflection\ClassReflection;
use Rector\DeadCode\NodeAnalyzer\IncludedFileAnalyzer;
use Rector\NodeManipulator\ClassConstManipulator;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Rector\AbstractRector;
use Rector\Reflection\ReflectionResolver;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Rector\Tests\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector\RemoveUnusedPrivateClassConstantRectorTest
 */
final class RemoveUnusedPrivateClassConstantRector extends AbstractRector
{
    public function __construct(
        private readonly ClassConstManipulator $classConstManipulator,
        private readonly ReflectionResolver $reflectionResolver,
        private readonly IncludedFileAnalyzer $includedFileAnalyzer,
        private readonly BetterNodeFinder $betterNodeFinder
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Remove unused class constants', [
            new CodeSample(
                <<<'CODE_SAMPLE'
class SomeClass
{
    private const SOME_CONST = 'dead';

    public function run()
    {
    }
}
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
class SomeClass
{
    public function run()
    {
    }
}
CODE_SAMPLE
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class, Enum_::class];
    }

    /**
     * @param Class_|Enum_ $node
     */
    public function refactor(Node $node): ?Node
    {
        $classReflection = $this->reflectionResolver->resolveClassReflection($node);
        if (! $classReflection instanceof ClassReflection) {
            return null;
        }

        $unusedClassConstKeys = [];
        foreach ($node->stmts as $key => $stmt) {
            if (! $stmt instanceof ClassConst) {
                continue;
            }

            if ($this->shouldSkipClassConst($classReflection, $stmt)) {
                continue;
            }

            if ($this->classConstManipulator->hasClassConstFetch($stmt, $classReflection, $node)) {
                continue;
            }

            $unusedClassConstKeys[] = $key;
        }

        if ($unusedClassConstKeys === []) {
            return null;
        }

        if ($this->includedFileAnalyzer->hasIncludedFile($node)) {
            return null;
        }

        if ($this->hasClassConstantFuncCall($node)) {
            return null;
        }

        // remove only after all constants are checked, so a constant used by another removed one is kept
        foreach ($unusedClassConstKeys as $unusedClassConstKey) {
            unset($node->stmts[$unusedClassConstKey]);
        }

        return $node;
    }

    /**
     * The constant name is mostly known only at runtime, e.g. constant('self::' . $name)
     */
    private function hasClassConstantFuncCall(Class_|Enum_ $classLike): bool
    {
        return $this->betterNodeFinder->findFirst($classLike->stmts, function (Node $node): bool {
            if (! $node instanceof FuncCall || ! $this->isName($node, 'constant')) {
                return false;
            }

            $nameExpr = $node->getArg('name', 0)?->value;

            // constant('PHP_EOL') is a global one
            return ! $nameExpr instanceof String_ || str_contains($nameExpr->value, '::');
        }) instanceof Node;
    }

    private function shouldSkipClassConst(ClassReflection $classReflection, ClassConst $classConst): bool
    {
        if (! $classConst->isPrivate()) {
            return true;
        }

        if (count($classConst->consts) !== 1) {
            return true;
        }

        return $this->hasParentClassOfEnumSuffix($classReflection);
    }

    private function hasParentClassOfEnumSuffix(ClassReflection $classReflection): bool
    {
        return array_any(
            $classReflection->getParentClassesNames(),
            fn (string $parentClassesName): bool => str_ends_with($parentClassesName, 'Enum')
        );
    }
}
