<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipByRefClosureUseBooleanAnd
{
    public function run(bool $isStrict)
    {
        $shouldThrow = true;

        $callback = static function () use (&$shouldThrow, $isStrict): bool {
            if ($shouldThrow && $isStrict) {
                throw new \RuntimeException();
            }

            return true;
        };

        $shouldThrow = false;

        return $callback();
    }
}
