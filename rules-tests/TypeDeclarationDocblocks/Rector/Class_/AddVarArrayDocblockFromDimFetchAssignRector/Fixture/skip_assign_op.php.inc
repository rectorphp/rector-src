<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\AddVarArrayDocblockFromDimFetchAssignRector\Fixture;

final class SkipAssignOp
{
    private array $items = [];

    public function run()
    {
        $this->items[] = 'name';
        $this->items += [5 => 100];
    }
}
