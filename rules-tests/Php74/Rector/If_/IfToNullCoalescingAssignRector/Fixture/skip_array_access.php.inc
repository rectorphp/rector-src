<?php

namespace Rector\Tests\Php74\Rector\If_\IfToNullCoalescingAssignRector\Fixture;

final class SkipArrayAccess
{
    public function issetOffset(\ArrayAccess $items)
    {
        if (! isset($items['a'])) {
            $items['a'] = 1;
        }
    }

    public function identicalOffset(\ArrayAccess $items)
    {
        if ($items['a'] === null) {
            $items['a'] = 1;
        }
    }

    public function nestedOffset(\ArrayAccess $items)
    {
        if ($items['a']['b'] === null) {
            $items['a']['b'] = 1;
        }
    }

    /**
     * @param \ArrayAccess[] $items
     */
    public function nestedInArray(array $items)
    {
        if (! isset($items['a']['b'])) {
            $items['a']['b'] = 1;
        }
    }
}
