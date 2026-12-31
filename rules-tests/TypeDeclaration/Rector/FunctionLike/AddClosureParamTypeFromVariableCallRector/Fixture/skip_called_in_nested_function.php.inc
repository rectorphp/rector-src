<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item;

final class SkipCalledInNestedFunction
{
    public function run(Item $item, array $others): array
    {
        $getName = function ($item) {
            return $item->name;
        };

        return [$getName($item), ...array_map(fn ($other) => $getName($other), $others)];
    }

    public function returned(Item $item): \Closure
    {
        $printItem = function ($item) {
            echo $item->name;
        };

        $printItem($item);

        return function ($other) use ($printItem) {
            $printItem($other);
        };
    }
}
