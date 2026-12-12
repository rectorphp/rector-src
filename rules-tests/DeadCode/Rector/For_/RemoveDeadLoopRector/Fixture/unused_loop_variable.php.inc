<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class UnusedLoopVariable
{
    public function run(array $values)
    {
        for ($i = 0; $i < count($values); ++$i) {
        }

        foreach ($values as $value) {
        }

        return $values;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class UnusedLoopVariable
{
    public function run(array $values)
    {
        return $values;
    }
}

?>
