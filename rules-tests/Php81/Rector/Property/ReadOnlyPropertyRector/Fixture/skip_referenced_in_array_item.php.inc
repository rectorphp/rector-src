<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipReferencedInArrayItem
{
    public function __construct(private array $items)
    {
    }

    public function share(): array
    {
        return [&$this->items];
    }
}
