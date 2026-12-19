<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class SkipSideEffectInDuplicatedValue
{
    public function run(int $value)
    {
        $removedIncrement = [
            'a' => $value++,
            'a' => 7,
        ];

        $movedIncrement = [
            'a' => 1,
            'b' => $value,
            'a' => $value++,
        ];

        $movedAssignOp = [
            'a' => 1,
            'b' => $value,
            'a' => $value += 5,
        ];

        $nestedAssign = [
            'a' => 1,
            'b' => $value,
            'a' => 1 + ($value = 5),
        ];

        $print = [
            'a' => print 'text',
            'a' => 2,
        ];
    }

    public function yieldValues()
    {
        return [
            'a' => yield 1,
            'a' => yield 2,
        ];
    }
}
