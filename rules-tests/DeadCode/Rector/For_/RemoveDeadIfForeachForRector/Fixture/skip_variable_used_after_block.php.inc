<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class SkipVariableUsedAfterBlock
{
    public function run(array $items, bool $check)
    {
        $lastItem = null;
        if ($check) {
            foreach ($items as $lastItem) {
            }
        }

        return $lastItem;
    }
}
