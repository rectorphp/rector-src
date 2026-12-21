<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class UnknownItems
{
    public function run($items)
    {
        return array_map(fn ($item) => $item['name'], $items);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class UnknownItems
{
    public function run($items)
    {
        return array_map(fn (array $item) => $item['name'], $items);
    }
}

?>
