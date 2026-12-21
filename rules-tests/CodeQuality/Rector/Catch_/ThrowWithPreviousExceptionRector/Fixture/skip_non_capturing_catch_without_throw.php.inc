<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class SkipNonCapturingCatchWithoutThrow
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\Throwable) {
            return null;
        }
    }
}
