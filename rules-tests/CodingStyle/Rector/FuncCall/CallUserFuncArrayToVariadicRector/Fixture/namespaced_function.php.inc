<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

class NamespacedFunction
{
    public function run($items)
    {
        call_user_func_array('App\Utils\some_function', $items);
        call_user_func_array('\App\Utils\some_function', $items);
        call_user_func_array('\some_function', $items);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

class NamespacedFunction
{
    public function run($items)
    {
        \App\Utils\some_function(...$items);
        \App\Utils\some_function(...$items);
        \some_function(...$items);
    }
}

?>
