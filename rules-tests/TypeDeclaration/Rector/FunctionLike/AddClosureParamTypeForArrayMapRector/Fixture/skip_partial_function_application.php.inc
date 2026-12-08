<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeForArrayMapRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run()
    {
        return array_map(function ($item) {
            return $item * 2;
        }, ?);
    }
}
