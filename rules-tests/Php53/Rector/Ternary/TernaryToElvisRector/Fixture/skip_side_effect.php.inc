<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

final class SkipSideEffect
{
    public function run(array $items, int $i): void
    {
        $a = $this->get() ? $this->get() : 99;
        $b = $items[$i++] ? $items[$i++] : 'default';
        $c = array_pop($items) ? array_pop($items) : 'fallback';
        $d = ($value = $items[0]) ? ($value = $items[0]) : 'fallback';
    }

    private function get(): int
    {
        return 1;
    }
}
