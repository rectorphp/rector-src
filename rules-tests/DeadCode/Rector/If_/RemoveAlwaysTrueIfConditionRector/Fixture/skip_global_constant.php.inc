<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

\define('SKIP_GLOBAL_CONSTANT_DEBUG', true);

final class SkipGlobalConstant
{
    public function run(bool $isCli)
    {
        if (SKIP_GLOBAL_CONSTANT_DEBUG) {
            echo 'debug';
        }

        if (SKIP_GLOBAL_CONSTANT_DEBUG && ! $isCli) {
            echo 'debug toolbar';
        }
    }
}
