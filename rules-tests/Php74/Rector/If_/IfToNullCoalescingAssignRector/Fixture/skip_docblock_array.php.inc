<?php

namespace Rector\Tests\Php74\Rector\If_\IfToNullCoalescingAssignRector\Fixture;

final class SkipDocblockArray
{
    /**
     * @param array<string, int> $items
     */
    public function run($items)
    {
        if (! isset($items['a'])) {
            $items['a'] = 1;
        }
    }
}
