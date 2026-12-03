<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamFromDimFetchKeyUseRector\Fixture;

final class SkipDocblockOnlyArrayKey
{
    /**
     * @param array<string, string> $items
     */
    public function process(array $items, $key)
    {
        return $items[$key];
    }
}
