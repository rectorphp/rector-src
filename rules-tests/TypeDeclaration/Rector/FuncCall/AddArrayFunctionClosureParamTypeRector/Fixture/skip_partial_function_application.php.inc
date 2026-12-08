<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrayFunctionClosureParamTypeRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run()
    {
        return array_filter(?, fn ($item) => $item * 2);
    }
}
