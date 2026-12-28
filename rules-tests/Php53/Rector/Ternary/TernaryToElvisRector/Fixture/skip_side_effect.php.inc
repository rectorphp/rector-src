<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function skipSideEffect(array $items, int $i)
{
    $a = $items[$i++] ? $items[$i++] : 'default';
    $b = $items[--$i] ? $items[--$i] : 'default';
    $c = array_pop($items) ? array_pop($items) : 'fallback';
    $d = ($value = $items[0]) ? ($value = $items[0]) : 'fallback';
}
