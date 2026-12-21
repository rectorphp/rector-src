<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class SkipStringItemsOrFalse
{
    public function run(string $value)
    {
        // list<string>|false
        $parts = preg_split('/,/', $value);

        return array_map(fn ($part) => $part[0], $parts);
    }
}
