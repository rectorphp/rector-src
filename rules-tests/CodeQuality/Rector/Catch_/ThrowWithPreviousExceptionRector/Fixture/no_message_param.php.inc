<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\WithoutMessageException;

final class NoMessageParam
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\PDOException $pdoException) {
            throw new WithoutMessageException();
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\WithoutMessageException;

final class NoMessageParam
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\PDOException $pdoException) {
            throw new WithoutMessageException(previous: $pdoException);
        }
    }
}

?>
