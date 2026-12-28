<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\FixturePhp74;

use Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source\WithoutMessageException;

final class SkipNoMessageParam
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
