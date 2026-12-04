<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\NumberCompareToMaxFuncCallRector\Fixture;

final class SkipDocblockOnlyInt
{
    /**
     * @param int $value
     * @param int $limit
     */
    public function run($value, $limit)
    {
        return $value < $limit ? $limit : $value;
    }
}
