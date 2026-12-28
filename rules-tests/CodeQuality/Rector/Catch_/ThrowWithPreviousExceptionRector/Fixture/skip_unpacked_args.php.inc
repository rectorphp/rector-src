<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class SkipUnpackedArgs
{
    public function run(array $args)
    {
        try {
            $someCode = 1;
        } catch (\LogicException $e) {
            throw new \RuntimeException(...$args);
        }
    }
}
