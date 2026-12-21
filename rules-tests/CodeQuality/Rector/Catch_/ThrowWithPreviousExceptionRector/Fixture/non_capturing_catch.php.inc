<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class NonCapturingCatch
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\LengthException) {
            throw new \LengthException('RSA modulus too short');
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class NonCapturingCatch
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\LengthException $e) {
            throw new \LengthException('RSA modulus too short', $e->getCode(), $e);
        }
    }
}

?>
