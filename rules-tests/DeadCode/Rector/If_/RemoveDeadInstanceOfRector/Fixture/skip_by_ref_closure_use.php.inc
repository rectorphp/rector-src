<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class SkipByRefClosureUse
{
    public function run()
    {
        $value = new \stdClass();

        $callback = function () use (&$value) {
            if ($value instanceof \stdClass) {
                return 1;
            }

            return 2;
        };

        $value = null;

        return $callback();
    }
}
