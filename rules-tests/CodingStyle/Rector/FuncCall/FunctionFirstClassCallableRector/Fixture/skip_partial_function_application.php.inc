<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\FunctionFirstClassCallableRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run()
    {
        return array_map(?, [1, 2, 3]);
    }
}
