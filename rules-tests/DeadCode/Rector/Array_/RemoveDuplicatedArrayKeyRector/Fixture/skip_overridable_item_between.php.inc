<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class SkipOverridableItemBetween
{
    public function run(array $options, string $name)
    {
        $spread = [
            'type' => 'text',
            ...$options,
            'type' => 'hidden',
        ];

        $variable = [
            'type' => 'text',
            $name => 'value',
            'type' => 'hidden',
        ];
    }
}
