<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class SkipIncrementInAssignedValue
{
    public function readSecondLine(array $lines)
    {
        $i = 0;

        // skip the header
        $line = $lines[$i++];
        $line = $lines[$i++];

        return [$i, $line];
    }

    public function countDown(int $n)
    {
        $last = --$n;
        $last = 0;

        return $n + $last;
    }

    public function addToTotal(int $total, int $amount)
    {
        $result = $total += $amount;
        $result = null;

        return [$total, $result];
    }
}
