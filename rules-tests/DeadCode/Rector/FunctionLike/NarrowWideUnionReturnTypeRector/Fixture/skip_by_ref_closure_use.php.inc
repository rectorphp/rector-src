<?php

namespace Rector\Tests\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector\Fixture;

final class SkipByRefClosureUse
{
    public function run()
    {
        $interval = '43s';

        $callback = static function () use (&$interval): ?string {
            return $interval;
        };

        $interval = null;

        return $callback();
    }
}
