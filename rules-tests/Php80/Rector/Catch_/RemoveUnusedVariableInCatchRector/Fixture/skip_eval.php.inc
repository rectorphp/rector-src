<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class SkipEval
{
    public function run()
    {
        try {
        } catch (\Throwable $throwable) {
            eval('echo $throwable->getMessage();');
        }
    }
}
