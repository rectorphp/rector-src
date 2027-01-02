<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class IncludeInOtherScope
{
    public function run(): bool
    {
        $valid = false;
        $callback = function () {
            include __DIR__ . '/../Source/legacy.inc.php';
        };

        if (! $valid) {
            return false;
        }

        return true;
    }

    public function load(): void
    {
        include __DIR__ . '/../Source/legacy.inc.php';

        if (1 === 1) {
            echo 'yes';
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class IncludeInOtherScope
{
    public function run(): bool
    {
        $valid = false;
        $callback = function () {
            include __DIR__ . '/../Source/legacy.inc.php';
        };

        return false;

        return true;
    }

    public function load(): void
    {
        include __DIR__ . '/../Source/legacy.inc.php';

        echo 'yes';
    }
}

?>
