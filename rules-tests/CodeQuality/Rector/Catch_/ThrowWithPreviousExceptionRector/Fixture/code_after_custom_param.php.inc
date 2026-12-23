<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\CodeAfterCustomParamException;

final class CodeAfterCustomParam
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

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\CodeAfterCustomParamException;

final class CodeAfterCustomParam
{
    public function run($pid)
    {
        try {
            $someCode = 1;
        } catch (\Throwable $e) {
            throw new CodeAfterCustomParamException('ups', $pid, previous: $e);
        }
    }
}

?>
