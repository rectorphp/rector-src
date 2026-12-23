<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Echo_;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Return_;
use Rector\PhpParser\Node\BetterNodeFinder;

/**
 * A file included in a method runs in its scope, so it can use $this, self and all private members, e.g. a template
 */
final readonly class IncludedFileAnalyzer
{
    public function __construct(
        private BetterNodeFinder $betterNodeFinder
    ) {
    }

    public function hasIncludedFile(Class_|Enum_ $class): bool
    {
        return $this->betterNodeFinder->findFirst($class->stmts, $this->isIncludedFile(...)) instanceof Node;
    }

    /**
     * An included file that is output or returned, e.g. a template.
     * An assigned one, e.g. $config = include 'config.php', is kept removable on purpose,
     * as it mostly returns data, even though it runs in the same scope.
     */
    private function isIncludedFile(Node $node): bool
    {
        if ($node instanceof Expression || $node instanceof Return_) {
            return $node->expr instanceof Include_;
        }

        if (! $node instanceof Echo_) {
            return false;
        }

        return array_any($node->exprs, fn (Expr $expr): bool => $expr instanceof Include_);
    }
}
