<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item;

final class SkipDocblockOnlyVarArg
{
    public function run($value): void
    {
        $printItem = function ($item) {
            echo $item->name;
        };

        /** @var Item $value */
        $printItem($value);
    }
}
