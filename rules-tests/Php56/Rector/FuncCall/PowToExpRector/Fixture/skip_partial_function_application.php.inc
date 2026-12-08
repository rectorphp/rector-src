<?php

namespace Rector\Tests\Php56\Rector\FuncCall\PowToExpRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run()
    {
        $square = pow(?, 2);
        $powerOfTwo = pow(2, ?);
    }
}
