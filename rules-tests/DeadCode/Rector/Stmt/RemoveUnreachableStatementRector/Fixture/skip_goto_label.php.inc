<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveUnreachableStatementRector\Fixture;

final class SkipGotoLabel
{
    public function cleanup(bool $isValid): int
    {
        if (! $isValid) {
            goto error;
        }

        return 1;

        error:
        return 2;
    }

    public function skipForward(): void
    {
        goto end;

        echo 'skipped';

        end:
        echo 'end';
    }
}
