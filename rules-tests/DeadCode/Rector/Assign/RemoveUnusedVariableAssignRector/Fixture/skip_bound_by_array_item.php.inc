<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipBoundByArrayItem
{
    public function inArray()
    {
        $value = 1;
        $references = [&$value];
        $value = 2;

        return $references;
    }

    public function destructured(array $items)
    {
        [&$first] = $items;
        $first = 2;

        return $items;
    }
}
