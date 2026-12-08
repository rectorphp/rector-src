<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run(array $items)
    {
        reset(?);
        $firstKey = key($items);

        end($items);
        $lastKey = key(?);
    }
}
