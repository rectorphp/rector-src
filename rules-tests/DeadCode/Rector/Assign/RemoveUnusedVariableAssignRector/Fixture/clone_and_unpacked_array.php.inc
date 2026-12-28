<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class CloneAndUnpackedArray
{
    public function run(array $items): void
    {
        $copy = clone $this;
        $allItems = [...$items];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class CloneAndUnpackedArray
{
    public function run(array $items): void
    {
    }
}

?>
