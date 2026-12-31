<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncToMethodCallRector\Fixture;

class SkipInvalidMethodName extends ParentOfSkipInvalidMethodName
{
    public function run($items)
    {
        call_user_func([$this, 'parent::run'], $items);
        call_user_func([$this, 'self::run'], $items);
        call_user_func([$this, 'some method'], $items);
        call_user_func([$this, 'some-method'], $items);
        call_user_func([$this, ''], $items);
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
