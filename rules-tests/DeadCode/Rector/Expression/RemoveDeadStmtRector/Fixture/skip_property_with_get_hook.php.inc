<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class SkipPropertyWithGetHook
{
    private array $items = [];

    public array $loadedItems {
        get => $this->items = $this->items ?: ['first'];
    }

    public function run()
    {
        $this->loadedItems;

        return $this->items;
    }
}
