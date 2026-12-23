<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class VariableNotChangedInLoop
{
    public function run(array $items, ?string $name): void
    {
        $flag = true;
        foreach ($items as $item) {
            if ($flag && $name !== null) {
                echo $name;
            }

            if ($this instanceof VariableNotChangedInLoop) {
                echo $item;
            }
        }
    }

    public function runInSwitch(int $type): void
    {
        $isReady = true;
        switch ($type) {
            case 1:
                if ($isReady) {
                    echo 'ready';
                }

                $isReady = false;
                break;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class VariableNotChangedInLoop
{
    public function run(array $items, ?string $name): void
    {
        $flag = true;
        foreach ($items as $item) {
            if ($name !== null) {
                echo $name;
            }

            echo $item;
        }
    }

    public function runInSwitch(int $type): void
    {
        $isReady = true;
        switch ($type) {
            case 1:
                echo 'ready';

                $isReady = false;
                break;
        }
    }
}

?>
