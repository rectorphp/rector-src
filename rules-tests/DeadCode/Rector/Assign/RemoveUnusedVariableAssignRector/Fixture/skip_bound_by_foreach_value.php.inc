<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipBoundByForeachValue
{
    public function run(array $items)
    {
        foreach ($items as &$item) {
            echo $item;
        }

        $item = 'last';

        return $items;
    }
}
