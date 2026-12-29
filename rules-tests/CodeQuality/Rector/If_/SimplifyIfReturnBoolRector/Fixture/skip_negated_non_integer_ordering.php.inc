<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class SkipNegatedNonIntegerOrdering
{
    public function floats(float $first, float $second): bool
    {
        if ($first < $second) {
            return false;
        }

        return true;
    }

    public function nullable(int $first, ?int $second): bool
    {
        if ($first >= $second) {
            return false;
        }

        return true;
    }

    public function unknown($first, $second): bool
    {
        if ($first > $second) {
            return false;
        }

        return true;
    }
}
