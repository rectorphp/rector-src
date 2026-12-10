<?php

namespace Rector\Tests\CodeQuality\Rector\Empty_\SimplifyEmptyCheckOnEmptyArrayRector\Fixture;

final class SkipNonTypedPropertyNoDefaultValueNeverAssigned
{
    /** @var array */
    private $property;

    public function isEmpty(): bool
    {
        return empty($this->property);
    }
}
