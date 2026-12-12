<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class SkipKeyUsedInNextStmt
{
    public function lastKey(array $pricesByDate)
    {
        foreach ($pricesByDate as $date => $price) {
        }

        return $date;
    }
}
