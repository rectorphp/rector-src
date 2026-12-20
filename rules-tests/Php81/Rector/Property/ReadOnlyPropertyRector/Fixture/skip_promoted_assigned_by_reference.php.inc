<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipPromotedAssignedByReference
{
    public function __construct(private array $items)
    {
    }

    public function share(array &$items): void
    {
        $this->items = &$items;
    }

    public function count(): int
    {
        return count($this->items);
    }
}
