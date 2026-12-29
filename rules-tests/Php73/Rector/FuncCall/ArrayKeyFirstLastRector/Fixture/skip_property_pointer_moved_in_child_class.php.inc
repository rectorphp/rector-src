<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

abstract class SkipPropertyPointerMovedInChildClass
{
    protected array $items = [];

    protected int|string|null $currentKey = null;

    public function rewind(): void
    {
        reset($this->items);
        $this->currentKey = key($this->items);
    }
}

final class SkipPropertyPointerMovedInChildClassChild extends SkipPropertyPointerMovedInChildClass
{
    public function next(): void
    {
        next($this->items);
        $this->currentKey = key($this->items);
    }
}
