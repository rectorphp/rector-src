<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class SkipSameKeyWrittenDifferentlyBetween
{
    public function run()
    {
        $numericString = [
            1 => 'A',
            '1' => 'B',
            1 => 'C',
        ];

        $quotes = [
            'type' => 'A',
            "type" => 'B',
            'type' => 'C',
        ];

        $float = [
            1 => 'A',
            1.5 => 'B',
            1 => 'C',
        ];

        $magicConstant = [
            'run' => 'A',
            __FUNCTION__ => 'B',
            'run' => 'C',
        ];
    }
}
