<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

class StaticMethodString
{
    public function run($items)
    {
        call_user_func_array('App\SomeClass::someMethod', $items);
        call_user_func_array('DateTime::createFromFormat', $items);
        call_user_func_array('self::someMethod', $items);
        call_user_func_array('Static::someMethod', $items);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

class StaticMethodString
{
    public function run($items)
    {
        \App\SomeClass::someMethod(...$items);
        \DateTime::createFromFormat(...$items);
        self::someMethod(...$items);
        static::someMethod(...$items);
    }
}

?>
