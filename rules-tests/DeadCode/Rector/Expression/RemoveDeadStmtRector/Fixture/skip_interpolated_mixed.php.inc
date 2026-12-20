<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepInterpolatedMixed
{
    public function run($value)
    {
        "$value";
    }
}
