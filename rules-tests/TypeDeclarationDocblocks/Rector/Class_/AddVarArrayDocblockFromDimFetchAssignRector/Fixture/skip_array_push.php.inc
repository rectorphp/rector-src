<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\AddVarArrayDocblockFromDimFetchAssignRector\Fixture;

final class SkipArrayPush
{
    private array $items = [];

    public function run()
    {
        $this->items[] = 'name';
        array_push($this->items, 100);
    }
}
