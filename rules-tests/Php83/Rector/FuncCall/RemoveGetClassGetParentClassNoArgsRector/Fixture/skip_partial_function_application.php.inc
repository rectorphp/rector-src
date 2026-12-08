<?php

namespace Rector\Tests\Php83\Rector\FuncCall\RemoveGetClassGetParentClassNoArgsRector\Fixture;

class SkipPartialFunctionApplication
{
    public function run()
    {
        return get_class(?);
    }
}
