<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class SkipNonCapturingCatchWithHiddenVariables
{
    public function run(array $data)
    {
        extract($data);

        try {
            $someCode = 1;
        } catch (\Throwable) {
            throw new \RuntimeException('ups');
        }
    }
}
