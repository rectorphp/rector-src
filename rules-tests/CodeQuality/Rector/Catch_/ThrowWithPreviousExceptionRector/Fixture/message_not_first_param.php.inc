<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\RetryAfterException;

final class MessageNotFirstParam
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\PDOException $pdoException) {
            throw new RetryAfterException();
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\RetryAfterException;

final class MessageNotFirstParam
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\PDOException $pdoException) {
            throw new RetryAfterException(message: $pdoException->getMessage(), previous: $pdoException);
        }
    }
}

?>
