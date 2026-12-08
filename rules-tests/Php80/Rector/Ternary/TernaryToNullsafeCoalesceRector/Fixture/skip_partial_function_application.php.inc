<?php

namespace Rector\Tests\Php80\Rector\Ternary\TernaryToNullsafeCoalesceRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run(?SomeObject $someObject)
    {
        $first = $someObject !== null ? $someObject->call(?, 1) : null;
        $second = $someObject !== null ? $someObject->call(...) : null;
        $third = $someObject !== null ? $someObject->chain()->call(?) : null;
    }
}
