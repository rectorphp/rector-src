<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\Rector\ClassMethod;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\InterpolatedString;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Return_;
use PHPStan\Analyser\Scope;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\TypeDeclaration\NodeAnalyzer\ReturnAnalyzer;
use Rector\ValueObject\PhpVersion;
use Rector\VendorLocker\NodeVendorLocker\ClassMethodReturnTypeOverrideGuard;
use Rector\VersionBonding\Contract\MinPhpVersionInterface;

/**
 * @see \Rector\Tests\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictStringReturnsRector\StringReturnTypeFromStrictStringReturnsRectorTest
 */
final class StringReturnTypeFromStrictStringReturnsRector extends AbstractRector implements MinPhpVersionInterface
{
    public function __construct(
        private readonly ClassMethodReturnTypeOverrideGuard $classMethodReturnTypeOverrideGuard,
        private readonly BetterNodeFinder $betterNodeFinder,
        private readonly ReturnAnalyzer $returnAnalyzer
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Add string return type based on returned strict string values', [
            new CodeSample(
                <<<'CODE_SAMPLE'
final class SomeClass
{
    public function foo($condition, $value)
    {
        if ($value) {
            return 'yes';
        }

        return strtoupper($value);
    }
}
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
final class SomeClass
{
    public function foo($condition, $value): string;
    {
        if ($value) {
            return 'yes';
        }

        return strtoupper($value);
    }
}
CODE_SAMPLE
                ,
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [ClassMethod::class, Function_::class];
    }

    /**
     * @param ClassMethod|Function_ $node
     */
    public function refactor(Node $node): ?Node
    {
        // already added → skip
        if ($node->returnType instanceof Node) {
            return null;
        }

        $returns = $this->betterNodeFinder->findReturnsScoped($node);
        if (! $this->returnAnalyzer->hasOnlyReturnWithExpr($node, $returns)) {
            return null;
        }

        // handled by another rule
        if ($this->hasAlwaysStringScalarReturn($returns)) {
            return null;
        }

        // anything that return strict string, but no strings only
        if (! $this->isAlwaysStringStrictType($returns)) {
            return null;
        }

        $scope = ScopeFetcher::fetch($node);
        if ($this->shouldSkipClassMethodForOverride($node, $scope)) {
            return null;
        }

        $node->returnType = new Identifier('string');
        return $node;
    }

    public function provideMinPhpVersion(): int
    {
        return PhpVersion::PHP_70;
    }

    private function shouldSkipClassMethodForOverride(ClassMethod|Function_ $functionLike, Scope $scope): bool
    {
        if (! $functionLike instanceof ClassMethod) {
            return false;
        }

        return $this->classMethodReturnTypeOverrideGuard->shouldSkipClassMethod($functionLike, $scope);
    }

    /**
     * @param Return_[] $returns
     */
    private function hasAlwaysStringScalarReturn(array $returns): bool
    {
        return array_all(
            $returns,
            fn (Return_ $return): bool => $return->expr instanceof String_ || $return->expr instanceof InterpolatedString
        );
    }

    /**
     * @param Return_[] $returns
     */
    private function isAlwaysStringStrictType(array $returns): bool
    {
        foreach ($returns as $return) {
            // void return
            if (! $return->expr instanceof Expr) {
                return false;
            }

            // concat is always string, even if PHPStan gives an error type for a possible array operand
            if ($return->expr instanceof Concat) {
                continue;
            }

            $exprType = $this->nodeTypeResolver->getNativeType($return->expr);
            if (! $exprType->isString()->yes()) {
                return false;
            }
        }

        return true;
    }
}
