<?php

declare(strict_types=1);

namespace Rector\DeadCode\Rector\If_;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Else_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\If_;
use PhpParser\NodeVisitor;
use Rector\DeadCode\SideEffect\SideEffectNodeDetector;
use Rector\Exception\ShouldNotHappenException;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PhpParser\Printer\BetterStandardPrinter;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\SimplifyIfElseWithSameContentRectorTest
 */
final class SimplifyIfElseWithSameContentRector extends AbstractRector
{
    public function __construct(
        private readonly BetterStandardPrinter $betterStandardPrinter,
        private readonly BetterNodeFinder $betterNodeFinder,
        private readonly SideEffectNodeDetector $sideEffectNodeDetector,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Remove if/else if they have same content', [
            new CodeSample(
                <<<'CODE_SAMPLE'
class SomeClass
{
    public function run()
    {
        if (true) {
            return 1;
        } else {
            return 1;
        }
    }
}
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
class SomeClass
{
    public function run()
    {
        return 1;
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
        return [If_::class];
    }

    /**
     * @param If_ $node
     * @return Stmt[]|null|int
     */
    public function refactor(Node $node): int|null|array
    {
        if (! $node->else instanceof Else_) {
            return null;
        }

        if (! $this->isIfWithConstantReturns($node)) {
            return null;
        }

        // the condition would not run anymore
        if ($this->hasConditionWithSideEffect($node)) {
            return null;
        }

        if ($node->stmts === []) {
            return NodeVisitor::REMOVE_NODE;
        }

        return $node->stmts;
    }

    private function hasConditionWithSideEffect(If_ $if): bool
    {
        $conds = [$if->cond, ...array_map(static fn (ElseIf_ $elseIf): Expr => $elseIf->cond, $if->elseifs)];

        if ($this->betterNodeFinder->hasInstancesOf($conds, [
            Assign::class,
            AssignOp::class,
            AssignRef::class,
            PreInc::class,
            PostInc::class,
            PreDec::class,
            PostDec::class,
        ])) {
            return true;
        }

        return array_any($conds, fn (Expr $expr): bool => $this->sideEffectNodeDetector->detect($expr));
    }

    private function isIfWithConstantReturns(If_ $if): bool
    {
        $possibleContents = [];
        $possibleContents[] = $this->betterStandardPrinter->print($if->stmts);

        foreach ($if->elseifs as $elseif) {
            $possibleContents[] = $this->betterStandardPrinter->print($elseif->stmts);
        }

        $else = $if->else;
        if (! $else instanceof Else_) {
            throw new ShouldNotHappenException();
        }

        $possibleContents[] = $this->betterStandardPrinter->print($else->stmts);

        $uniqueContents = array_unique($possibleContents);

        // only one content for all
        return count($uniqueContents) === 1;
    }
}
