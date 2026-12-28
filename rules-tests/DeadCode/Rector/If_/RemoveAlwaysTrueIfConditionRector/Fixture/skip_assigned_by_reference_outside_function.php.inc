<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

/** @var array<string, bool> $cache */
$cache = [];

$result = &$cache['key'];
assert(is_bool($result) || $result === null);
if (isset($result)) {
    echo 'cached';
}
