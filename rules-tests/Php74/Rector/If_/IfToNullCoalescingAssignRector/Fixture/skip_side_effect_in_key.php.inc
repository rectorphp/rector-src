<?php

namespace Rector\Tests\Php74\Rector\If_\IfToNullCoalescingAssignRector\Fixture;

final class SkipSideEffectInKey
{
    public function methodCall(array $items, \Iterator $keys)
    {
        if ($items[$keys->key()] === null) {
            $items[$keys->key()] = 1;
        }
    }

    public function increment(array $items, int $i)
    {
        if (! isset($items[$i++])) {
            $items[$i++] = 1;
        }
    }
}
