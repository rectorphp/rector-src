<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class SkipGetDefinedVars
{
    public function run()
    {
        try {
        } catch (\Throwable $throwable) {
            return get_defined_vars();
        }
    }
}
