<?php

declare(strict_types=1);

namespace Rector\CodeQuality\NodeFactory;

use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Variable;
use Rector\CodeQuality\ValueObject\ComparedExprAndValueExpr;
use Rector\NodeAnalyzer\ExprAnalyzer;
use Rector\PhpParser\Comparing\NodeComparator;
use Rector\PhpParser\Node\NodeFactory;

final readonly class InArrayFromRepeatedCompareFactory
{
    public function __construct(
        private NodeComparator $nodeComparator,
        private NodeFactory $nodeFactory,
        private ExprAnalyzer $exprAnalyzer
    ) {
    }

    /**
     * Builds the "$value, [...]" args of an in_array() call from a repeated compare chain,
     * once all compared expressions are confirmed equal. Returns null when the chain is too
     * short, the compared expressions differ, or a value or compared expression is not a plain
     * variable or constant value, as in_array() changes how often and when each one is evaluated.
     *
     * @param ComparedExprAndValueExpr[] $comparedExprAndValueExprs
     * @return Arg[]|null
     */
    public function createInArrayArgs(array $comparedExprAndValueExprs): ?array
    {
        if (count($comparedExprAndValueExprs) < 3) {
            return null;
        }

        $valueExprs = [];
        foreach ($comparedExprAndValueExprs as $comparedExprAndValueExpr) {
            $valueExpr = $comparedExprAndValueExpr->getValueExpr();

            // the array literal evaluates every item up front, while the &&/|| chain stops early,
            // e.g. null !== $a && null !== $a->get() would call get() on null
            if (! $this->isSafeToEvaluateEagerly($valueExpr)) {
                return null;
            }

            $valueExprs[] = $valueExpr;
        }

        /** @var ComparedExprAndValueExpr $firstComparedExprAndValue */
        $firstComparedExprAndValue = array_pop($comparedExprAndValueExprs);

        // all compared expr must be equal
        foreach ($comparedExprAndValueExprs as $comparedExprAndValueExpr) {
            if (! $this->nodeComparator->areNodesEqual(
                $firstComparedExprAndValue->getComparedExpr(),
                $comparedExprAndValueExpr->getComparedExpr()
            )) {
                return null;
            }
        }

        // the chain evaluates the compared expr once per compare, in_array() only once,
        // e.g. f() === 1 || f() === 2 differs when f() returns 0, then 2
        $comparedExpr = $firstComparedExprAndValue->getComparedExpr();
        if (! $this->isSafeToEvaluateEagerly($comparedExpr)) {
            return null;
        }

        $array = $this->nodeFactory->createArray($valueExprs);

        return $this->nodeFactory->createArgs([$comparedExpr, $array]);
    }

    private function isSafeToEvaluateEagerly(Expr $expr): bool
    {
        // reading a plain variable has no side effect; $$name could evaluate a call
        if ($expr instanceof Variable) {
            return is_string($expr->name);
        }

        return ! $this->exprAnalyzer->isDynamicExpr($expr);
    }
}
