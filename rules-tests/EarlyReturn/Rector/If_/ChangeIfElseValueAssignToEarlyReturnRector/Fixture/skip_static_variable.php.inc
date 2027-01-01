<?php

namespace Rector\Tests\EarlyReturn\Rector\If_\ChangeIfElseValueAssignToEarlyReturnRector\Fixture;

function getLogger(string $class)
{
    static $logger = null;

    if ($logger !== null) {
        return $logger;
    }

    if (is_a($class, SomeLogger::class, true)) {
        $logger = new $class();
    } else {
        $logger = new SomeLogger();
    }

    return $logger;
}
