<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\Foreach_;
use Rector\DeadCode\SideEffect\SideEffectNodeDetector;
use Rector\NodeAnalyzer\VariableAnalyzer;
use Rector\PhpParser\Node\BetterNodeFinder;

/**
 * The header of a loop with an empty body can do the work,
 * e.g. for (; $text[$this->position] === ' '; $this->position++);
 */
final readonly class LoopHeaderEffectAnalyzer
{
    public function __construct(
        private BetterNodeFinder $betterNodeFinder,
        private SideEffectNodeDetector $sideEffectNodeDetector,
        private VariableAnalyzer $variableAnalyzer
    ) {
    }

    public function hasEffect(For_|Foreach_ $loop): bool
    {
        if ($loop instanceof Foreach_) {
            $exprs = array_filter([$loop->keyVar, $loop->valueVar]);

            return (bool) $this->betterNodeFinder->findFirst(
                $exprs,
                fn (Node $node): bool => $this->isProperty($node) || $this->isKeptVariable($node)
            );
        }

        return (bool) $this->betterNodeFinder->findFirst(
            [...$loop->init, ...$loop->cond, ...$loop->loop],
            fn (Node $node): bool => $this->isKeptVariable($node)
                || $this->isPropertyChange($node)
                || $this->sideEffectNodeDetector->detectCallExpr($node)
        );
    }

    /**
     * The value is available after the function ends
     */
    private function isKeptVariable(Node $node): bool
    {
        if (! $node instanceof Variable) {
            return false;
        }

        return $this->variableAnalyzer->isStaticOrGlobal($node) || $this->variableAnalyzer->isUsedByReference($node);
    }

    private function isPropertyChange(Node $node): bool
    {
        if (! $node instanceof Assign && ! $node instanceof AssignOp && ! $node instanceof AssignRef
            && ! $node instanceof PreInc && ! $node instanceof PostInc && ! $node instanceof PreDec && ! $node instanceof PostDec) {
            return false;
        }

        return $this->betterNodeFinder->findFirst($node->var, $this->isProperty(...)) instanceof Node;
    }

    private function isProperty(Node $node): bool
    {
        return $node instanceof PropertyFetch || $node instanceof StaticPropertyFetch;
    }
}
