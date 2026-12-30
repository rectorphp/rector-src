<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class SkipNotNull
{
    public function run(array $items, string $name, int $position)
    {
        $items[] = 'value';

        return $items[$name] ?? $items[$position] ?? [$name => 1, 'value'];
    }
}
