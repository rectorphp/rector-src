<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\AddVarArrayDocblockFromDimFetchAssignRector\Fixture;

final class SkipNonEmptyDefault
{
    private array $items = [1, 2];

    public function run()
    {
        $this->items[] = 'name';
    }
}
