<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\PreviousAfterOptionalParamsException;

final class PreviousAfterOptionalParams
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

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\PreviousAfterOptionalParamsException;

final class PreviousAfterOptionalParams
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\Throwable $e) {
            throw new PreviousAfterOptionalParamsException('ups', 0, 'server_error', previous: $e);
        }
    }
}

?>
