<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipByRefClosureUse
{
    public function run()
    {
        $shouldThrow = true;

        $callback = static function () use (&$shouldThrow): bool {
            if ($shouldThrow) {
                throw new \RuntimeException();
            }

            return true;
        };

        $shouldThrow = false;

        return $callback();
    }
}
