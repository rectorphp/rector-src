<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

class SkipInvalidStringCallable
{
    public function run($items)
    {
        call_user_func_array('SomeClass::', $items);
        call_user_func_array('SomeClass::some::method', $items);
        call_user_func_array('some function', $items);
        call_user_func_array('', $items);
    }
}
