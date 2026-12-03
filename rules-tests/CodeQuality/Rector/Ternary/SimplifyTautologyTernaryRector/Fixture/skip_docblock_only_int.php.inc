<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\SimplifyTautologyTernaryRector\Fixture;

final class SkipDocblockOnlyInt
{
    /**
     * @param int $value
     * @param int $other
     */
    public function run($value, $other)
    {
        return $value === $other ? $value : $other;
    }
}
