<?php

namespace Rector\Tests\Php74\Rector\Assign\NullCoalescingOperatorRector\Fixture;

final class SkipSideEffectTarget
{
    public function run(array $items, int $i)
    {
        $items[$i++] = $items[$i++] ?? 'default';
        $items[$this->key()] = $items[$this->key()] ?? 'default';
        $items[$i--] = $items[$i--] === null ? 'default' : $items[$i--];
        $items[key($items)] = isset($items[key($items)]) ? $items[key($items)] : 'default';

        return $items;
    }

    private function key(): string
    {
        return 'key';
    }
}
