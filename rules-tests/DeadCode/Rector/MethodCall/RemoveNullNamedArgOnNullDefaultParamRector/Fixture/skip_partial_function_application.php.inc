<?php

namespace Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullNamedArgOnNullDefaultParamRector\Fixture;

use Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullNamedArgOnNullDefaultParamRector\Source\SomeExternalClass;

final class SkipPartialFunctionApplication
{
    public function run()
    {
        return SomeExternalClass::withMiddleNotNullDefault(?, item: null);
    }
}
