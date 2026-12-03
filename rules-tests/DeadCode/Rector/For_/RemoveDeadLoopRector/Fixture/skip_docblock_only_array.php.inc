<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class SkipDocblockOnlyArray
{
    /**
     * @param array $values
     */
    public function run($values)
    {
        foreach ($values as $value) {
        }
    }
}
