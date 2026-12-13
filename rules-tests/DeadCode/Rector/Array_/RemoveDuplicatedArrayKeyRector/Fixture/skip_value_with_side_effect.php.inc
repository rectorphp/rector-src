<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class SkipValueWithSideEffect
{
    public function run(array $lines): array
    {
        return [
            'title' => array_shift($lines),
            'title' => array_shift($lines),
            'body' => $lines,
        ];
    }
}
