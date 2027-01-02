<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Rule;

use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Block;
use PhpParser\Node\Stmt\Case_;
use PhpParser\Node\Stmt\Catch_;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\Else_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Finally_;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\TryCatch;
use PhpParser\Node\Stmt\While_;
use PhpParser\NodeFinder;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * A variable assigned before an if(), but read only in one of its branches, is
 * computed for nothing on every other path. Move the assignment into the branch.
 *
 * @implements Rule<FunctionLike>
 * @see \Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\NoBranchOnlyVariableBeforeIfRuleTest
 */
final readonly class NoBranchOnlyVariableBeforeIfRule implements Rule
{
    /**
     * @api used in test
     */
    public const string ERROR_MESSAGE = 'Variable "$%s" is assigned before the if(), but used only in one of its branches. Move the assignment into that branch, next to its usage.';

    /**
     * @var string[]
     */
    private const array SCOPE_READING_FUNCTIONS = ['compact', 'extract', 'get_defined_vars'];

    private NodeFinder $nodeFinder;

    public function __construct()
    {
        $this->nodeFinder = new NodeFinder();
    }

    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    /**
     * @param FunctionLike $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $functionStmts = $node->getStmts();
        if ($functionStmts === null || $this->hasDynamicVariableAccess($functionStmts)) {
            return [];
        }

        $ruleErrors = [];
        foreach ($this->resolveStmtLists($functionStmts) as $stmts) {
            foreach ($stmts as $key => $stmt) {
                if (! $stmt instanceof Expression || ! $stmt->expr instanceof Assign) {
                    continue;
                }

                $assign = $stmt->expr;
                if (! $assign->var instanceof Variable || ! is_string($assign->var->name)) {
                    continue;
                }

                $variableName = $assign->var->name;
                if (! $this->isBranchOnlyVariable(
                    $assign,
                    $variableName,
                    array_slice($stmts, $key + 1),
                    $functionStmts
                )) {
                    continue;
                }

                $ruleErrors[] = RuleErrorBuilder::message(sprintf(self::ERROR_MESSAGE, $variableName))
                    ->identifier('rector.branchOnlyVariableBeforeIf')
                    ->line($stmt->getStartLine())
                    ->build();
            }
        }

        return $ruleErrors;
    }

    /**
     * @param Stmt[] $nextStmts
     * @param Stmt[] $functionStmts
     */
    private function isBranchOnlyVariable(
        Assign $assign,
        string $variableName,
        array $nextStmts,
        array $functionStmts
    ): bool {
        $skippedStmts = [];
        $if = null;

        foreach ($nextStmts as $nextStmt) {
            if ($this->countVariable([$nextStmt], $variableName) === 0) {
                $skippedStmts[] = $nextStmt;
                continue;
            }

            $if = $nextStmt;
            break;
        }

        if (! $if instanceof If_) {
            return false;
        }

        $conds = [$if->cond];
        $branchesStmts = [$if->stmts];

        foreach ($if->elseifs as $elseif) {
            $conds[] = $elseif->cond;
            $branchesStmts[] = $elseif->stmts;
        }

        if ($if->else instanceof Else_) {
            $branchesStmts[] = $if->else->stmts;
        }

        if ($this->countVariable($conds, $variableName) !== 0) {
            return false;
        }

        $branchCounts = array_filter(
            array_map(
                fn (array $branchStmts): int => $this->countVariable($branchStmts, $variableName),
                $branchesStmts
            ),
            static fn (int $count): bool => $count > 0
        );

        if (count($branchCounts) !== 1) {
            return false;
        }

        // read or written anywhere else, e.g. after the if() or in the next loop iteration
        if ($this->countVariable($functionStmts, $variableName) !== array_sum($branchCounts) + 1) {
            return false;
        }

        // the assigned value would differ in the branch
        return ! $this->isAssignSourceChanged($assign, [...$skippedStmts, ...$conds]);
    }

    /**
     * @param Node[] $nodesBeforeBranch
     */
    private function isAssignSourceChanged(Assign $assign, array $nodesBeforeBranch): bool
    {
        $sourceVariableNames = $this->resolveVariableNames([$assign->expr]);
        if ($sourceVariableNames === []) {
            return false;
        }

        $writes = $this->nodeFinder->find(
            $nodesBeforeBranch,
            static fn (Node $node): bool => $node instanceof Assign || $node instanceof AssignOp || $node instanceof AssignRef
        );

        foreach ($writes as $write) {
            /** @var Assign|AssignOp|AssignRef $write */
            $writtenVariableNames = $this->resolveVariableNames([$write->var]);
            if (array_intersect($sourceVariableNames, $writtenVariableNames) !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * Statement lists of the function itself, without the ones of nested functions and classes,
     * as those are processed on their own
     *
     * @param Stmt[] $functionStmts
     * @return array<Stmt[]>
     */
    private function resolveStmtLists(array $functionStmts): array
    {
        $nestedObjectIds = [];
        $nestedScopeNodes = $this->nodeFinder->find(
            $functionStmts,
            static fn (Node $node): bool => $node instanceof FunctionLike || $node instanceof ClassLike
        );

        foreach ($nestedScopeNodes as $nestedScopeNode) {
            foreach ($this->nodeFinder->find([$nestedScopeNode], static fn (Node $node): bool => true) as $nestedNode) {
                $nestedObjectIds[spl_object_id($nestedNode)] = true;
            }
        }

        $stmtLists = [$functionStmts];

        foreach ($this->nodeFinder->find($functionStmts, static fn (Node $node): bool => true) as $node) {
            if (isset($nestedObjectIds[spl_object_id($node)])) {
                continue;
            }

            if ($node instanceof If_ || $node instanceof ElseIf_ || $node instanceof Else_ || $node instanceof Foreach_ || $node instanceof For_ || $node instanceof While_ || $node instanceof Do_ || $node instanceof TryCatch || $node instanceof Catch_ || $node instanceof Finally_ || $node instanceof Case_ || $node instanceof Block) {
                $stmtLists[] = $node->stmts;
            }
        }

        return $stmtLists;
    }

    /**
     * @param Stmt[] $functionStmts
     */
    private function hasDynamicVariableAccess(array $functionStmts): bool
    {
        return $this->nodeFinder->findFirst($functionStmts, static function (Node $node): bool {
            if ($node instanceof Variable) {
                return ! is_string($node->name);
            }

            if (! $node instanceof FuncCall || ! $node->name instanceof Name) {
                return false;
            }

            return in_array($node->name->toLowerString(), self::SCOPE_READING_FUNCTIONS, true);
        }) instanceof Node;
    }

    /**
     * @param Node[] $nodes
     */
    private function countVariable(array $nodes, string $variableName): int
    {
        return count(array_keys($this->resolveVariableNames($nodes), $variableName, true));
    }

    /**
     * @param Node[] $nodes
     * @return string[]
     */
    private function resolveVariableNames(array $nodes): array
    {
        $variableNames = [];
        foreach ($this->nodeFinder->findInstanceOf($nodes, Variable::class) as $variable) {
            if (is_string($variable->name)) {
                $variableNames[] = $variable->name;
            }
        }

        return $variableNames;
    }
}
