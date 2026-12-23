<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\FixturePhp74;

class DefaultCode
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\Throwable $throwable) {
            throw new \RuntimeException('ups');
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\FixturePhp74;

class DefaultCode
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\Throwable $throwable) {
            throw new \RuntimeException('ups', 0, $throwable);
        }
    }
}

?>
