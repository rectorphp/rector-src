<?php

namespace Rector\Tests\Php55\Rector\Class_\ClassConstantToSelfClassRector\Fixture;

final class SkipFunctionInMethod
{
    public function run()
    {
        function functionInMethod()
        {
            return __CLASS__;
        }
    }
}
