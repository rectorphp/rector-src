<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class SkipUsortUnknownItems
{
    public function run(array $items)
    {
        usort(
            $items,
            fn ($a, $b): int => $a['key'] <=> $b['key']
        );
    }
}

?>
