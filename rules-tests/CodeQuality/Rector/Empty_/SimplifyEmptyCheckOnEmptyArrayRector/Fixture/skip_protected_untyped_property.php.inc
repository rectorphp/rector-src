<?php

namespace Rector\Tests\CodeQuality\Rector\Empty_\SimplifyEmptyCheckOnEmptyArrayRector\Fixture;

final class SkipProtectedUntypedProperty
{
    /** @var string[] */
    protected $items = [];

    public function isEmpty(): bool
    {
        return empty($this->items);
    }
}
