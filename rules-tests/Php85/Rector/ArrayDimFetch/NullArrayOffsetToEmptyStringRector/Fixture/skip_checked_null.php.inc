<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class SkipCheckedNull
{
    public function run(array $items, ?string $name)
    {
        if ($name === null) {
            return null;
        }

        return $items[$name];
    }
}
