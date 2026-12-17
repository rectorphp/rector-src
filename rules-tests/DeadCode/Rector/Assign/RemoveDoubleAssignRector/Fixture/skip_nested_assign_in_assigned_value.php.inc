<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class SkipNestedAssignInAssignedValue
{
    public function run(string $raw)
    {
        $length = strlen($trimmed = trim($raw));
        $length = 5;

        return [$length, $trimmed];
    }
}
