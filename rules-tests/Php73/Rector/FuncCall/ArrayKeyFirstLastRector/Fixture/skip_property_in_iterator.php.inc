<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class SkipPropertyInIterator implements \Iterator
{
    private int|string|null $currentKey = null;

    public function __construct(private array $items)
    {
    }

    public function rewind(): void
    {
        reset($this->items);
        $this->currentKey = key($this->items);
    }

    public function next(): void
    {
        next($this->items);
        $this->currentKey = key($this->items);
    }

    public function valid(): bool
    {
        return $this->currentKey !== null;
    }

    public function current(): mixed
    {
        return $this->items[$this->currentKey];
    }

    public function key(): mixed
    {
        return $this->currentKey;
    }
}
