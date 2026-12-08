<?php

namespace Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullArgOnNullDefaultParamRector\Fixture;

use Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullArgOnNullDefaultParamRector\Source\SomeExternalClass;

final class SkipPartialFunctionApplication
{
    public function run(SomeExternalClass $someExternalClass)
    {
        return $someExternalClass->callWithDefaultNull(?);
    }
}
