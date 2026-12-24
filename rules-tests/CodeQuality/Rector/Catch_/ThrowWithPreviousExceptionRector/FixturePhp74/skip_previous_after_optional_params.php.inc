<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\FixturePhp74;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\PreviousAfterOptionalParamsException;

final class SkipPreviousAfterOptionalParams
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\Throwable $e) {
            throw new PreviousAfterOptionalParamsException('ups', 0, 'server_error');
        }
    }
}
