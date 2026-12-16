<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SkipByRefClosureUse
{
    public function run()
    {
        $value = '43s';

        $callback = function () use (&$value) {
            return (string) $value;
        };

        $value = null;

        return $callback();
    }
}
