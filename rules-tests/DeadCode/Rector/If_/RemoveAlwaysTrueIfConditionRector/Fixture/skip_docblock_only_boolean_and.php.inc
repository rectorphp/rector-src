<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

class SkipDocblockOnlyBooleanAnd
{
    public function run(int $limit)
    {
        if ($this->getCount() > 0 && $limit > 50) {
            return 'yes';
        }

        return 'no';
    }

    /**
     * @return positive-int
     */
    private function getCount(): int
    {
        return random_int(0, 10);
    }
}
