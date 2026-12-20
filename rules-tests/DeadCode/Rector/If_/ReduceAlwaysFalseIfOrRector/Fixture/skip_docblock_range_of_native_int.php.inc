<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class SkipDocblockRangeOfNativeInt
{
    /**
     * @param int<2, 36> $base
     */
    public static function fromBase(string $number, int $base): string
    {
        if ($base < 2 || $base > 36) {
            throw new \InvalidArgumentException('The base must be between 2 and 36.');
        }

        return base_convert($number, $base, 10);
    }
}
