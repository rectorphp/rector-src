<?php

namespace Rector\Tests\CodeQuality\Rector\Assign\CombinedAssignRector\Fixture;

final class SkipSideEffectInVariable
{
    private int $position = 0;

    public function run(array $items, int $i)
    {
        $items[$i++] = $items[$i++] + 10;
        $items[--$i] = $items[--$i] . 'suffix';
        $items[$i = 5] = $items[$i = 5] + 10;
        $items[$this->nextPosition()] = $items[$this->nextPosition()] + 10;

        return $items;
    }

    private function nextPosition(): int
    {
        return $this->position++;
    }
}
