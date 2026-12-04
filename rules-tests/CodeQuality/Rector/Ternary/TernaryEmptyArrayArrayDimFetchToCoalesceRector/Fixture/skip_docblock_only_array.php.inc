<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\TernaryEmptyArrayArrayDimFetchToCoalesceRector\Fixture;

final class SkipDocblockOnlyArray
{
    /**
     * @var array<string, string>
     */
    private $items = [];

    public function run()
    {
        return ! empty($this->items) ? $this->items[0] : 'default';
    }
}
