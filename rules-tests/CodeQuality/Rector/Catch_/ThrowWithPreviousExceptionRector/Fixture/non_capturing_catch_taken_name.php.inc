<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class NonCapturingCatchTakenName
{
    public function run($e)
    {
        try {
            $someCode = 1;
        } catch (\Exception) {
            throw new \RuntimeException("$e failed");
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class NonCapturingCatchTakenName
{
    public function run($e)
    {
        try {
            $someCode = 1;
        } catch (\Exception $e2) {
            throw new \RuntimeException("$e failed", $e2->getCode(), $e2);
        }
    }
}

?>
