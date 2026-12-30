<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class SkipDocblockOnly
{
    /**
     * @param string|null $name
     */
    public function run(array $items, $name)
    {
        return $items[$name];
    }
}
