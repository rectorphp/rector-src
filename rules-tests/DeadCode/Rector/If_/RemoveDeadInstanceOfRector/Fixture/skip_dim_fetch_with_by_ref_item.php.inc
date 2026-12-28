<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class SkipDimFetchWithByRefItem
{
    public function run(\DateTime $dateTime): void
    {
        $items = ['date' => $dateTime];

        $date = &$items['date'];
        $date = null;

        if (! $items['date'] instanceof \DateTime) {
            echo 'reset by reference';
        }
    }
}
