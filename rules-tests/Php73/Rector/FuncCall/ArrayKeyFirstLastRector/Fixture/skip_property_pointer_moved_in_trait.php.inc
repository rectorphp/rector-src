<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

trait SkipPropertyPointerMovedInTraitTrait
{
    public function next(): void
    {
        next($this->items);
        $this->currentKey = key($this->items);
    }
}

final class SkipPropertyPointerMovedInTrait
{
    use SkipPropertyPointerMovedInTraitTrait;

    private array $items = [];

    private int|string|null $currentKey = null;

    public function rewind(): void
    {
        reset($this->items);
        $this->currentKey = key($this->items);
    }
}
