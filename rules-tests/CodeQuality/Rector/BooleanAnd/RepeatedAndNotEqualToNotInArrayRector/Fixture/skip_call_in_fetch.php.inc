<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class SkipCallInFetch
{
    public function run(): bool
    {
        if ($this->getItem()->status !== 'a' && $this->getItem()->status !== 'b' && $this->getItem()->status !== 'c') {
            return true;
        }

        return $this->items[next_key()] !== 'a' && $this->items[next_key()] !== 'b' && $this->items[next_key()] !== 'c';
    }
}
