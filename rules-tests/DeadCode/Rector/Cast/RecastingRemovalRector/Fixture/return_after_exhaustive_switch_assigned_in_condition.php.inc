<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class ReturnAfterExhaustiveSwitchAssignedInCondition
{
    public function run(bool $value): bool
    {
        switch ($isEnabled = $value) {
            case true:
                return true;

            case false:
                return false;
        }

        return (bool) $isEnabled;
    }
}
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class ReturnAfterExhaustiveSwitchAssignedInCondition
{
    public function run(bool $value): bool
    {
        switch ($isEnabled = $value) {
            case true:
                return true;

            case false:
                return false;
        }

        return $isEnabled;
    }
}
