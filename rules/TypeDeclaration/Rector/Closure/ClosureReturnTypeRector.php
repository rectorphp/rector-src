<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\Rector\Closure;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\NeverType;
use Rector\NodeAnalyzer\VariableAnalyzer;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\AstResolver;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PHPStanStaticTypeMapper\Enum\TypeKind;
use Rector\Rector\AbstractRector;
use Rector\Reflection\ReflectionResolver;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\StaticTypeMapper\StaticTypeMapper;
use Rector\TypeDeclaration\TypeAnalyzer\TooWideReturnTypeAnalyzer;
use Rector\TypeDeclaration\TypeInferer\ReturnTypeInferer;
use Rector\ValueObject\PhpVersion;
use Rector\VersionBonding\Contract\MinPhpVersionInterface;

/**
 * @see \Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\ClosureReturnTypeRectorTest
 */
final class ClosureReturnTypeRector extends AbstractRector implements MinPhpVersionInterface
{
    public function __construct(
        private readonly ReturnTypeInferer $returnTypeInferer,
        private readonly StaticTypeMapper $staticTypeMapper,
        private readonly BetterNodeFinder $betterNodeFinder,
        private readonly TooWideReturnTypeAnalyzer $tooWideReturnTypeAnalyzer,
        private readonly VariableAnalyzer $variableAnalyzer,
        private readonly AstResolver $astResolver,
        private readonly ReflectionResolver $reflectionResolver,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Add return type to closures based on known return values', [
            new CodeSample(
                <<<'CODE_SAMPLE'
function () {
    return 100;
};
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
function (): int {
    return 100;
};
CODE_SAMPLE
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Closure::class];
    }

    /**
     * @param Closure $node
     */
    public function refactor(Node $node): ?Node
    {
        // type is already set
        if ($node->returnType instanceof Node) {
            return null;
        }

        $closureReturnType = $this->returnTypeInferer->inferFunctionLike($node);

        // handled by other rules
        if ($closureReturnType instanceof NeverType) {
            return null;
        }

        $returnedExprs = [];
        foreach ($this->betterNodeFinder->findReturnsScoped($node) as $return) {
            if ($return->expr instanceof Expr) {
                $returnedExprs[] = $return->expr;
            }
        }

        // value can be changed from outside, e.g. after a closure is created
        $byRefVariable = $this->betterNodeFinder->findFirst(
            $returnedExprs,
            fn (Node $node): bool => $node instanceof Variable && $this->variableAnalyzer->isUsedByReference($node)
        );
        if ($byRefVariable instanceof Node) {
            return null;
        }

        // a closure of a mixin is bound to another object, where $this->method() is a macro of that object
        if ($this->isMixinClosureCallingMacro($node, $returnedExprs)) {
            return null;
        }

        if ($this->tooWideReturnTypeAnalyzer->isTooWide($closureReturnType, $returnedExprs)) {
            return null;
        }

        $returnTypeNode = $this->staticTypeMapper->mapPHPStanTypeToPhpParserNode($closureReturnType, TypeKind::RETURN);
        if (! $returnTypeNode instanceof Node) {
            return null;
        }

        $node->returnType = $returnTypeNode;
        return $node;
    }

    public function provideMinPhpVersion(): int
    {
        return PhpVersion::PHP_70;
    }

    /**
     * @param Expr[] $returnedExprs
     */
    private function isMixinClosureCallingMacro(Closure $closure, array $returnedExprs): bool
    {
        $scope = $closure->getAttribute(AttributeKey::SCOPE);
        if (! $scope instanceof Scope) {
            return false;
        }

        $methodReflection = $scope->getFunction();
        if (! $methodReflection instanceof MethodReflection || ! $this->returnsOnlyClosures($methodReflection)) {
            return false;
        }

        foreach ($returnedExprs as $returnedExpr) {
            if (! $returnedExpr instanceof MethodCall || ! $this->isName($returnedExpr->var, 'this')) {
                continue;
            }

            // another method of the mixin, which is a macro at runtime
            $calledMethodReflection = $this->reflectionResolver->resolveMethodReflectionFromMethodCall($returnedExpr);
            if ($calledMethodReflection instanceof MethodReflection && $this->returnsOnlyClosures(
                $calledMethodReflection
            )) {
                return true;
            }
        }

        return false;
    }

    private function returnsOnlyClosures(MethodReflection $methodReflection): bool
    {
        $classMethod = $this->astResolver->resolveClassMethodFromMethodReflection($methodReflection);
        if (! $classMethod instanceof ClassMethod) {
            return false;
        }

        $returns = $this->betterNodeFinder->findReturnsScoped($classMethod);
        if ($returns === []) {
            return false;
        }

        foreach ($returns as $return) {
            if (! $return->expr instanceof Closure && ! $return->expr instanceof ArrowFunction) {
                return false;
            }
        }

        return true;
    }
}
