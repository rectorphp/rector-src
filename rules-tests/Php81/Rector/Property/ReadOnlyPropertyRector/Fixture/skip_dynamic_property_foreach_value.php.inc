<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipDynamicPropertyForeachValue
{
    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function run(string $name, array $values): void
    {
        foreach ($values as $this->$name) {
        }
    }
}
