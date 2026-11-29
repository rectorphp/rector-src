<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\SimplifyTautologyTernaryRector\Fixture;

final class SkipFloatZero
{
    public function run(float $value): float
    {
        $rounded = round($value, 2);

        return $rounded === 0.0 ? 0.0 : $rounded;
    }

    public function runNotIdentical(float $value): float
    {
        $rounded = round($value, 2);

        return $rounded !== 0.0 ? $rounded : 0.0;
    }

    public function runZeroOnLeft(float $value): float
    {
        $rounded = round($value, 2);

        return 0.0 === $rounded ? 0.0 : $rounded;
    }
}
