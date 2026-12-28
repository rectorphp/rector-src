<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipReferencedByProperty
{
    private int $flag = 1;

    public function run(): void
    {
        $this->flag = &$value;
        $value = 5;
    }
}
