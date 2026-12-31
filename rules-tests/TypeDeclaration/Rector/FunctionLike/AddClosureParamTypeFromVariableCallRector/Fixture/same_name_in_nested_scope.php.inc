<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item;

final class SameNameInNestedScope
{
    public function run(Item $item): array
    {
        $printItem = function ($item) {
            echo $item->name;
        };

        $printItem($item);

        return [
            function ($printItem) {
                return $printItem;
            },
            function () {
                $printItem = 'local';
                return $printItem;
            },
            fn ($printItem) => $printItem,
        ];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item;

final class SameNameInNestedScope
{
    public function run(Item $item): array
    {
        $printItem = function (\Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector\Source\Item $item) {
            echo $item->name;
        };

        $printItem($item);

        return [
            function ($printItem) {
                return $printItem;
            },
            function () {
                $printItem = 'local';
                return $printItem;
            },
            fn ($printItem) => $printItem,
        ];
    }
}

?>
