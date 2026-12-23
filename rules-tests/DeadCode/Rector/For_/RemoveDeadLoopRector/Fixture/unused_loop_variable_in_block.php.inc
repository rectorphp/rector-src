<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class UnusedLoopVariableInBlock
{
    public function run(array $values)
    {
        if ($values !== []) {
            echo 'values';

            foreach ($values as $value) {
            }
        } else {
            $value = 'none';
            echo $value;
        }

        return $values;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class UnusedLoopVariableInBlock
{
    public function run(array $values)
    {
        if ($values !== []) {
            echo 'values';
        } else {
            $value = 'none';
            echo $value;
        }

        return $values;
    }
}

?>
