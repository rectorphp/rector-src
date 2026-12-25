<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadIfBlockRector\Fixture;

final class SkipAssignInCondition
{
    private int $count = 0;

    public function run($value, $items)
    {
        if (! ($first = $items[0])) {
        }

        if ($value && ($second = $items[1])) {
        }

        if ($value++) {
        }

        if (--$this->count) {
        }

        if ($value) {
            echo 'value';
        } elseif (($third = $items[2]) === null) {
        }

        if ($value) {
            echo 'value';
        } elseif ($items ??= []) {
        }

        return [$first, $second, $third, $value, $items];
    }
}
