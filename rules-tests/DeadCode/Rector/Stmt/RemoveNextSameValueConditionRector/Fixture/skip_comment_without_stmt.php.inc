<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class SkipCommentWithoutStmt
{
    public function run(array $items)
    {
        if ($items === []) {
            echo 1;
        }

        // nothing to do yet
        if ($items === []) {
        }
    }
}
