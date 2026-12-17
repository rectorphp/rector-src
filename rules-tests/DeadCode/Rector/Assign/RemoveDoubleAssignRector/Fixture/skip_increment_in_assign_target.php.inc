<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class SkipIncrementInAssignTarget
{
    public function run(array $items, int $i)
    {
        $items[$i++]->name = 1;
        $items[$i++]->name = 2;

        return $i;
    }
}
