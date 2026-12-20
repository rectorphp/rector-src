<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipDynamicPropertyListAssign
{
    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function run(string $name, array $values): void
    {
        [$this->$name] = $values;
    }
}
