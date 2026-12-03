<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Rule;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\BinaryOp\LogicalAnd;
use PhpParser\Node\Expr\BinaryOp\LogicalOr;
use PhpParser\Node\Expr\BinaryOp\LogicalXor;
use PhpParser\Node\Expr\BooleanNot;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\While_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\TrinaryLogic;
use PHPStan\Type\ObjectType;

/**
 * TrinaryLogic object is always truthy, use ->yes(), ->no() or ->maybe() to get bool
 *
 * @implements Rule<Node>
 * @see \Rector\Utils\PHPStan\Tests\Rule\NoTrinaryLogicInConditionRule\NoTrinaryLogicInConditionRuleTest
 */
final class NoTrinaryLogicInConditionRule implements Rule
{
    private const string ERROR_MESSAGE = 'TrinaryLogic object is always true in a condition. Call ->yes(), ->no() or ->maybe() on it.';

    public function getNodeType(): string
    {
        return Node::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $ruleErrors = [];

        foreach ($this->resolveConditionExprs($node) as $conditionExpr) {
            if (! new ObjectType(TrinaryLogic::class)->isSuperTypeOf($scope->getType($conditionExpr))->yes()) {
                continue;
            }

            $ruleErrors[] = RuleErrorBuilder::message(self::ERROR_MESSAGE)
                ->identifier('rector.trinaryLogicInCondition')
                ->line($conditionExpr->getStartLine())
                ->build();
        }

        return $ruleErrors;
    }

    /**
     * @return Expr[]
     */
    private function resolveConditionExprs(Node $node): array
    {
        if ($node instanceof If_ || $node instanceof ElseIf_ || $node instanceof While_ || $node instanceof Do_ || $node instanceof Ternary) {
            return [$node->cond];
        }

        if ($node instanceof BooleanNot) {
            return [$node->expr];
        }

        if ($node instanceof BooleanAnd || $node instanceof BooleanOr || $node instanceof LogicalAnd || $node instanceof LogicalOr || $node instanceof LogicalXor) {
            return [$node->left, $node->right];
        }

        return [];
    }
}
