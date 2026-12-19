<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class SkipSideEffectBetween
{
    public function run(int $value, array $lines)
    {
        $assign = [
            'a' => 1,
            'b' => $value = 5,
            'a' => $value,
        ];

        $increment = [
            'a' => 1,
            'b' => $value++,
            'a' => $value,
        ];

        $call = [
            'a' => 1,
            'b' => array_shift($lines),
            'a' => $lines,
        ];
    }
}
