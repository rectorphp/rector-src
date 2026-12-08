<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\SimplifyArraySearchRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run(array $items)
    {
        $first = array_search(?, $items) !== false;
        $second = array_search(...) === false;
    }
}
