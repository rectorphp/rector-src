<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\Node\Stmt\Expression;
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
     * A file with a used value, e.g. $config = include 'config.php', is not a template
     */
    public function isIncludedFile(Node $node): bool
    {
        return $node instanceof Expression && $node->expr instanceof Include_;
    }
}
