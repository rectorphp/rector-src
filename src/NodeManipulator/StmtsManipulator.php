<?php

declare(strict_types=1);

namespace Rector\NodeManipulator;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Finally_;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\TryCatch;
use PhpParser\Node\Stmt\While_;
use PhpParser\NodeVisitor;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\DeadCode\NodeAnalyzer\ExprUsedInNodeAnalyzer;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpDocParser\NodeTraverser\SimpleCallableNodeTraverser;
use Rector\PhpParser\Comparing\NodeComparator;
use Rector\PhpParser\Node\FileNode;
use Rector\ValueObject\Application\File;

final readonly class StmtsManipulator
{
    public function __construct(
        private SimpleCallableNodeTraverser $simpleCallableNodeTraverser,
        private NodeComparator $nodeComparator,
        private ExprUsedInNodeAnalyzer $exprUsedInNodeAnalyzer,
        private CurrentFileProvider $currentFileProvider
    ) {
    }

    /**
     * @param Stmt[] $stmts
     */
    public function getUnwrappedLastStmt(array $stmts): null|Expr|Stmt
    {
        if ($stmts === []) {
            return null;
        }

        $lastStmtKey = array_key_last($stmts);
        $lastStmt = $stmts[$lastStmtKey];

        if ($lastStmt instanceof Expression) {
            $lastStmt->expr->setAttribute(AttributeKey::COMMENTS, $lastStmt->getAttribute(AttributeKey::COMMENTS));
            return $lastStmt->expr;
        }

        return $lastStmt;
    }

    /**
     * @param Stmt[] $stmts
     * @return Stmt[]
     */
    public function filterOutExistingStmts(ClassMethod $classMethod, array $stmts): array
    {
        $this->simpleCallableNodeTraverser->traverseNodesWithCallable(
            (array) $classMethod->stmts,
            function (Node $node) use (&$stmts): null {
                foreach ($stmts as $key => $assign) {
                    if (! $this->nodeComparator->areNodesEqual($node, $assign)) {
                        continue;
                    }

                    unset($stmts[$key]);
                }

                return null;
            }
        );

        return $stmts;
    }

    /**
     * @param StmtsAware $stmtsAware
     */
    public function isVariableUsedInNextStmt(Node $stmtsAware, int $jumpToKey, string $variableName): bool
    {
        if ($stmtsAware->stmts === null) {
            return false;
        }

        $lastKey = array_key_last($stmtsAware->stmts);
        $stmts = [];

        for ($key = $jumpToKey; $key <= $lastKey; ++$key) {
            if (! isset($stmtsAware->stmts[$key])) {
                // can be just removed
                continue;
            }

            $stmts[] = $stmtsAware->stmts[$key];
        }

        if ($stmtsAware instanceof TryCatch) {
            $stmts = array_merge($stmts, $stmtsAware->catches);

            if ($stmtsAware->finally instanceof Finally_) {
                $stmts = array_merge($stmts, $stmtsAware->finally->stmts);
            }
        }

        $variable = new Variable($variableName);
        if ($this->isVariableUsed($stmts, $variable)) {
            return true;
        }

        return $this->isVariableUsedAfterBlock($stmtsAware, $stmtsAware->stmts[$jumpToKey - 1] ?? null, $variable);
    }

    /**
     * Once a nested block ends, the stmts after it run, or the next iteration of a loop around it, e.g.
     *
     * if ($items) {
     *     foreach ($items as $key => $item) {
     *     }
     * }
     *
     * return $key;
     */
    private function isVariableUsedAfterBlock(Node $block, ?Stmt $currentStmt, Variable $variable): bool
    {
        if ($this->isVariableScope($block)) {
            return false;
        }

        $file = $this->currentFileProvider->getFile();
        if (! $file instanceof File) {
            return false;
        }

        $child = $block;
        foreach ($this->resolveParentNodes($file->getNewStmts(), $block) as $parentNode) {
            if ($parentNode instanceof For_ || $parentNode instanceof Foreach_ || $parentNode instanceof While_ || $parentNode instanceof Do_) {
                if ($this->isVariableUsed([$parentNode], $variable, $currentStmt)) {
                    return true;
                }
            } elseif (! $parentNode instanceof If_ && $this->isVariableUsed(
                $this->resolveNodesAfterChild($parentNode, $child),
                $variable
            )) {
                return true;
            }

            if ($this->isVariableScope($parentNode)) {
                return false;
            }

            $child = $parentNode;
        }

        return false;
    }

    private function isVariableScope(Node $node): bool
    {
        return $node instanceof FunctionLike || $node instanceof Namespace_ || $node instanceof FileNode;
    }

    /**
     * @param Node[] $nodes
     */
    private function isVariableUsed(array $nodes, Variable $variable, ?Stmt $skippedStmt = null): bool
    {
        $isUsed = false;
        $this->simpleCallableNodeTraverser->traverseNodesWithCallable(
            $nodes,
            function (Node $node) use ($variable, $skippedStmt, &$isUsed): ?int {
                if ($node === $skippedStmt) {
                    return NodeVisitor::DONT_TRAVERSE_CURRENT_AND_CHILDREN;
                }

                if ($this->exprUsedInNodeAnalyzer->isUsed($node, $variable)) {
                    $isUsed = true;
                    return NodeVisitor::STOP_TRAVERSAL;
                }

                return null;
            }
        );

        return $isUsed;
    }

    /**
     * From the closest parent to the root one
     *
     * @param Node[] $nodes
     * @return Node[]
     */
    private function resolveParentNodes(array $nodes, Node $searchedNode): array
    {
        foreach ($nodes as $node) {
            $childNodes = $this->resolveChildNodes($node);
            if (in_array($searchedNode, $childNodes, true)) {
                return [$node];
            }

            $parentNodes = $this->resolveParentNodes($childNodes, $searchedNode);
            if ($parentNodes !== []) {
                return [...$parentNodes, $node];
            }
        }

        return [];
    }

    /**
     * @return Node[]
     */
    private function resolveNodesAfterChild(Node $parentNode, Node $childNode): array
    {
        $childNodes = $this->resolveChildNodes($parentNode);
        $childPosition = array_search($childNode, $childNodes, true);

        return $childPosition === false ? [] : array_slice($childNodes, $childPosition + 1);
    }

    /**
     * @return list<Node>
     */
    private function resolveChildNodes(Node $node): array
    {
        $childNodes = [];
        foreach ($node->getSubNodeNames() as $subNodeName) {
            $subNode = $node->{$subNodeName};
            foreach (is_array($subNode) ? $subNode : [$subNode] as $childNode) {
                if ($childNode instanceof Node) {
                    $childNodes[] = $childNode;
                }
            }
        }

        return $childNodes;
    }
}
