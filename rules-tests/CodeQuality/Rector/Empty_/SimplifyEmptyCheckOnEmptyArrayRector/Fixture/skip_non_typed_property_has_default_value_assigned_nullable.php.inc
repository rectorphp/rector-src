<?php

namespace Rector\Tests\CodeQuality\Rector\Empty_\SimplifyEmptyCheckOnEmptyArrayRector\Fixture;

final class SkipNonTypedPropertyHasDefaultValueAssignedNullable
{
    /** @var array */
    private $property = [];

    public function run()
    {
        if (rand(0, 1)) {
            $this->property = null;
        } else {
            $this->property = [];
        }
    }

    public function isEmpty(): bool
    {
        return empty($this->property);
    }
}
