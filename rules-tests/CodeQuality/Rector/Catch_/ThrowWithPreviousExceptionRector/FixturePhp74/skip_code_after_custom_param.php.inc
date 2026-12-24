<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\FixturePhp74;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\CodeAfterCustomParamException;

final class SkipCodeAfterCustomParam
{
    public function run($pid)
    {
        try {
            $someCode = 1;
        } catch (\Throwable $e) {
            throw new CodeAfterCustomParamException('ups', $pid);
        }
    }
}
