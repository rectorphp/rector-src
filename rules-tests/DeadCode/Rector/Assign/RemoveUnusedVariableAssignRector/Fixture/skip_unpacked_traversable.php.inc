<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipUnpackedTraversable
{
    public function run(\Traversable $rows): void
    {
        $loadedRows = [...$rows];
    }
}
