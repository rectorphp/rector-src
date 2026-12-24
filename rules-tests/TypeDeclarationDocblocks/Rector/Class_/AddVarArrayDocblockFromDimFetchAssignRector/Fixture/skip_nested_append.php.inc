<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\AddVarArrayDocblockFromDimFetchAssignRector\Fixture;

final class SkipNestedAppend
{
    private array $items = [];

    public function run()
    {
        $this->items[] = 'name';
        $this->items[][] = 100;
    }
}
