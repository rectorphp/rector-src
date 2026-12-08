<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class SkipPartialFunctionApplication
{
    public function run()
    {
        return usort(?, fn ($a, $b): int => $a['key'] <=> $b['key']);
    }
}
