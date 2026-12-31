<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

function same_name_function()
{
}

class SameNameFunctionInNamespace
{
    public function run($items)
    {
        call_user_func_array('same_name_function', $items);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector\Fixture;

function same_name_function()
{
}

class SameNameFunctionInNamespace
{
    public function run($items)
    {
        \same_name_function(...$items);
    }
}

?>
