<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\AddVarArrayDocblockFromDimFetchAssignRector\Fixture;

final class SkipPassedByReference
{
    private array $items = [];

    public function run()
    {
        $this->items[] = 'name';
        $this->fill($this->items);
    }

    private function fill(array &$items): void
    {
        $items[] = 100;
    }
}
