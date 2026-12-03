<?php

namespace Rector\Tests\Php80\Rector\Ternary\TernaryToNullsafeCoalesceRector\Fixture;

use Rector\Tests\Php80\Rector\Ternary\TernaryToNullsafeCoalesceRector\Source\SomeObject;

final class SkipDocblockOnlyReturn
{
    public function run(?SomeObject $someObject)
    {
        return null !== $someObject ? $someObject->findDocblockString() : '';
    }
}
