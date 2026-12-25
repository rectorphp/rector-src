<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Cast;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Param;
use PHPStan\Type\Type;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\PhpParser\Node\BetterNodeFinder;

final readonly class CastedParamAnalyzer
{
    public function __construct(
        private BetterNodeFinder $betterNodeFinder,
        private NodeNameResolver $nodeNameResolver,
        private NodeTypeResolver $nodeTypeResolver,
    ) {
    }

    /**
     * A cast of the param to the type it should already have, e.g. (bool) $value on bool,
     * means other types than the docblock one are passed
     */
    public function isCastedToType(Param $param, Closure|ArrowFunction $functionLike, Type $type): bool
    {
        $paramName = $this->nodeNameResolver->getName($param);
        if ($paramName === null) {
            return false;
        }

        $stmts = $functionLike instanceof ArrowFunction ? [$functionLike->expr] : $functionLike->stmts;

        return (bool) $this->betterNodeFinder->findFirst(
            $stmts,
            fn (Node $node): bool => $node instanceof Cast
                && $node->expr instanceof Variable
                && $this->nodeNameResolver->isName($node->expr, $paramName)
                && $this->nodeTypeResolver->getNativeType($node)
                    ->isSuperTypeOf($type)
                    ->yes()
        );
    }
}
