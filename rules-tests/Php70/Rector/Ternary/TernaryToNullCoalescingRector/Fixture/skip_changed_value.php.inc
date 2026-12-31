<?php

namespace Rector\Tests\Php70\Rector\Ternary\TernaryToNullCoalescingRector\Fixture;

final class SkipChangedValue
{
    public function run(array $items, int $index)
    {
        $first = isset($items[$index++]) ? $items[$index++] : null;
        $second = $items[++$index] === null ? 'default' : $items[++$index];
        $third = $items[$index--] !== null ? $items[$index--] : 'default';
        $fourth = is_null($items[$index += 2]) ? 'default' : $items[$index += 2];
    }
}
