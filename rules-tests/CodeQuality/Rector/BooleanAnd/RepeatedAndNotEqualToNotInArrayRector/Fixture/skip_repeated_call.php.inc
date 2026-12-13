<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class SkipRepeatedCall
{
    private int $counter = 0;

    public function run(): bool
    {
        if (next_value() !== 1 && next_value() !== 2 && next_value() !== 3) {
            return true;
        }

        if ($this->nextValue() !== 1 && $this->nextValue() !== 2 && $this->nextValue() !== 3) {
            return true;
        }

        return self::staticValue() != 1 && self::staticValue() != 2 && self::staticValue() != 3;
    }

    private function nextValue(): int
    {
        return $this->counter++;
    }

    private static function staticValue(): int
    {
        return random_int(0, 3);
    }
}

function next_value(): int
{
    static $counter = 0;

    return $counter++;
}
