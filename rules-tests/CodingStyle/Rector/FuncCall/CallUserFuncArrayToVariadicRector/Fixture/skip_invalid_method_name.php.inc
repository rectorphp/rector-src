<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

class SkipInvalidMethodName extends ParentOfSkipInvalidMethodName
{
    public function run($items)
    {
        call_user_func_array([$this, 'parent::run'], $items);
        call_user_func_array([$this, 'self::run'], $items);
        call_user_func_array([$this, 'some method'], $items);
        call_user_func_array([$this, 'some-method'], $items);
        call_user_func_array([$this, ''], $items);
    }

    public function __call($name, $arguments)
    {
        return $name;
    }
}

class ParentOfSkipInvalidMethodName
{
    public function run($items)
    {
        return $items;
    }
}
