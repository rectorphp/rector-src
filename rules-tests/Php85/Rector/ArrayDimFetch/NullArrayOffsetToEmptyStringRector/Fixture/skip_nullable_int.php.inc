<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class SkipNullableInt
{
    public function run(array $items, ?int $position)
    {
        return $items[$position];
    }
}
