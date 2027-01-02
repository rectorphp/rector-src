<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

$valid = false;
require __DIR__ . '/../Source/legacy.inc.php';

if (! $valid) {
    echo 'invalid';
}
