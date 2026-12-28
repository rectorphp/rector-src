<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\ArrayMessageException;

final class ArrayMessageParam
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\PDOException $pdoException) {
            throw new ArrayMessageException();
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\ArrayMessageException;

final class ArrayMessageParam
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\PDOException $pdoException) {
            throw new ArrayMessageException(previous: $pdoException);
        }
    }
}

?>
