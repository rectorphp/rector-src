<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\SimplifyTautologyTernaryRector\Fixture;

final class SkipTwoFloats
{
    public function run(float $first, float $second): float
    {
        return $first === $second ? $second : $first;
    }
}
