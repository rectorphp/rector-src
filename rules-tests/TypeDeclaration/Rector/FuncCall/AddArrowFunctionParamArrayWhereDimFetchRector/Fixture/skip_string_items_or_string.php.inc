<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class SkipStringItemsOrString
{
    /**
     * @param list<string>|string $parts
     */
    public function run($parts)
    {
        return array_map(fn ($part) => $part[0], $parts);
    }
}
