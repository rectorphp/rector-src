<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class SkipCurrentCallAfter
{
    public function lastEntry(array $pricesByDate)
    {
        end($pricesByDate);
        $date = key($pricesByDate);
        $price = current($pricesByDate);

        return [$date, $price];
    }

    public function sameStmt(array $pricesByDate)
    {
        end($pricesByDate);

        return [key($pricesByDate), pos($pricesByDate)];
    }
}
