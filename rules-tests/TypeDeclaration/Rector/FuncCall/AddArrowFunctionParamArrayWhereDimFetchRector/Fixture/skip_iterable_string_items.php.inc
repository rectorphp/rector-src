<?php

namespace Rector\Tests\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector\Fixture;

final class SkipIterableStringItems
{
    /**
     * @param iterable<string> $parts
     */
    public function run(iterable $parts)
    {
        return array_map(fn ($part) => $part[0], $parts);
    }
}
