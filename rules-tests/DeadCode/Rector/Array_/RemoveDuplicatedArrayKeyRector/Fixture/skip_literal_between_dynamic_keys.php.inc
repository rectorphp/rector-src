<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class SkipLiteralBetweenDynamicKeys
{
    private const TYPE = 'type';

    public function run(string $name)
    {
        $variable = [
            $name => 'text',
            'type' => 'value',
            $name => 'hidden',
        ];

        $constant = [
            self::TYPE => 'text',
            'type' => 'value',
            self::TYPE => 'hidden',
        ];
    }
}
