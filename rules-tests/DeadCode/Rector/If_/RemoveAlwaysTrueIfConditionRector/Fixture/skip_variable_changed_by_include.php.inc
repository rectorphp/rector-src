<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipVariableChangedByInclude
{
    public function run(): bool
    {
        $valid = false;
        require __DIR__ . '/../Source/legacy.inc.php';

        if (! $valid) {
            return false;
        }

        return true;
    }

    public function booleanAnd(int $value): bool
    {
        $valid = false;
        include_once __DIR__ . '/../Source/legacy.inc.php';

        if (! $valid && $value > 5) {
            return false;
        }

        return true;
    }

    public function inLoop(array $files): bool
    {
        $valid = false;
        foreach ($files as $file) {
            if (! $valid) {
                echo $file;
            }

            include $file;
        }

        return true;
    }
}
