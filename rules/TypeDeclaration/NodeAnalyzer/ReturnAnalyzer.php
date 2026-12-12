<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\NodeAnalyzer;

use PhpParser\Node\Expr;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Return_;
use PHPStan\Type\NeverType;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\TypeDeclaration\TypeInferer\SilentVoidResolver;

final readonly class ReturnAnalyzer
{
    public function __construct(
        private SilentVoidResolver $silentVoidResolver,
        private NodeTypeResolver $nodeTypeResolver
    ) {
    }

    /**
     * @param Return_[] $returns
     */
    public function hasOnlyReturnWithExpr(ClassMethod|Function_ $functionLike, array $returns): bool
    {
        if ($functionLike->stmts === null) {
            return false;
        }

        // void or combined with yield/yield from
        if ($returns === []) {
            return false;
        }

        // possible void
        foreach ($returns as $return) {
            if (! $return->expr instanceof Expr) {
                return false;
            }

            // a function with "never" return type must not contain any return
            if ($this->nodeTypeResolver->getNativeType($return->expr) instanceof NeverType) {
                return false;
            }
        }

        // possible silent void
        return ! $this->silentVoidResolver->hasSilentVoid($functionLike);
    }
}
