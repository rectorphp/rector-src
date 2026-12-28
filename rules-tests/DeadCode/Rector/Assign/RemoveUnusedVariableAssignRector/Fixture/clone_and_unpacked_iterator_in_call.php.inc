<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class CloneAndUnpackedIteratorInCall
{
    public function run(\Traversable $rows, $object): void
    {
        $processed = $this->process(clone $object);
        $processedRows = $this->process([...$rows]);
    }

    private function process($value)
    {
        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class CloneAndUnpackedIteratorInCall
{
    public function run(\Traversable $rows, $object): void
    {
        $this->process(clone $object);
        $this->process([...$rows]);
    }

    private function process($value)
    {
        return $value;
    }
}

?>
