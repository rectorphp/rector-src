<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class SkipArrayAccess
{
    public function run(\ArrayAccess $items, ?string $name)
    {
        return $items[$name];
    }
}
