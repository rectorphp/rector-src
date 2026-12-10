<?php

namespace Rector\Tests\CodeQuality\Rector\Empty_\SimplifyEmptyCheckOnEmptyArrayRector\Fixture;

final class SkipPublicUntypedProperty
{
    /** @var string[] */
    public $items = [];

    public function isEmpty(): bool
    {
        return empty($this->items);
    }
}
