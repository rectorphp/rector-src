<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveUnreachableStatementRector\Fixture;

final class SkipNestedGotoLabel
{
    public function cleanup(bool $isValid): int
    {
        if (! $isValid) {
            goto error;
        }

        return 1;

        if ($isValid) {
            error:
            return 2;
        }
    }
}
