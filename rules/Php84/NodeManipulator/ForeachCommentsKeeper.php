<?php

declare(strict_types=1);

namespace Rector\Php84\NodeManipulator;

use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use Rector\BetterPhpDocParser\Comment\CommentsMerger;
use Rector\NodeTypeResolver\Node\AttributeKey;

/**
 * Moves comments of a replaced foreach with a single if to the new stmt
 * @see \Rector\Tests\Php84\NodeManipulator\ForeachCommentsKeeperTest
 */
final readonly class ForeachCommentsKeeper
{
    public function __construct(
        private CommentsMerger $commentsMerger
    ) {
    }

    public function keep(Stmt $newStmt, Foreach_ $foreach, If_ $if, ?Stmt $prevStmt, ?Stmt $nextStmt): void
    {
        /** @var Node[] $mergedNodes */
        $mergedNodes = array_filter([$prevStmt, $foreach, $if, $if->cond, ...$if->stmts, $nextStmt]);
        $this->commentsMerger->keepComments($newStmt, $mergedNodes);

        // foreach variables do not exist outside the arrow function, so their @var would be invalid
        $comments = array_filter(
            $newStmt->getComments(),
            fn (Comment $comment): bool => ! $this->isForeachVariableVarDoc($comment, $foreach)
        );

        $newStmt->setAttribute(AttributeKey::COMMENTS, array_values($comments));
    }

    private function isForeachVariableVarDoc(Comment $comment, Foreach_ $foreach): bool
    {
        if (! $comment instanceof Doc) {
            return false;
        }

        // only a lone @var without description, to avoid losing any text
        if (preg_match('#^/\*\*[\s*]*@var\s[^@\n]+\s\$(?<name>\w+)[\s*]*\*/$#', $comment->getText(), $match) !== 1) {
            return false;
        }

        return array_any([$foreach->keyVar, $foreach->valueVar], fn (?Expr $foreachVar): bool => $foreachVar instanceof Variable && $foreachVar->name === $match['name']);
    }
}
