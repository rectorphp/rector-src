<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item;

final class SkipPassedByName
{
    public function compact(Item $item): array
    {
        $getName = function ($item) {
            return $item->name;
        };

        $name = $getName($item);

        return compact('name', 'getName');
    }

    public function definedVars(Item $item): array
    {
        $getName = function ($item) {
            return $item->name;
        };

        $name = $getName($item);

        return get_defined_vars();
    }
}
