<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

abstract class SkipPropertyPointerMovedInParentClassParent
{
    protected array $items = [];

    protected int|string|null $currentKey = null;

    public function next(): void
    {
        next($this->items);
        $this->currentKey = key($this->items);
    }
}

final class SkipPropertyPointerMovedInParentClass extends SkipPropertyPointerMovedInParentClassParent
{
    public function rewind(): void
    {
        reset($this->items);
        $this->currentKey = key($this->items);
    }
}
