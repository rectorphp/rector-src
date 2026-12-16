<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class SkipByRefClosureUseBooleanAnd
{
    public function run()
    {
        $value = new \stdClass();

        $callback = function () use (&$value) {
            if ($value instanceof \stdClass && mt_rand(0, 1)) {
                return 1;
            }

            return 2;
        };

        $value = null;

        return $callback();
    }
}
