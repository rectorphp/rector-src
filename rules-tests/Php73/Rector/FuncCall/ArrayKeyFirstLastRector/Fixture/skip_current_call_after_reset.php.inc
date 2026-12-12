<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class SkipCurrentCallAfterReset
{
    public function firstEntry(array $pricesByDate)
    {
        reset($pricesByDate);
        $date = key($pricesByDate);
        $price = current($pricesByDate);

        return [$date, $price];
    }

    public function movedOnlyInBranch(array $pricesByDate, bool $flag)
    {
        end($pricesByDate);
        $date = key($pricesByDate);

        if ($flag) {
            reset($pricesByDate);
        }

        return [$date, current($pricesByDate)];
    }
}
