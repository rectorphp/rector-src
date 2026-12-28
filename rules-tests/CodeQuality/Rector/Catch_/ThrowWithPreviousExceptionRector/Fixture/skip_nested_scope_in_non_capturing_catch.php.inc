<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class SkipNestedScopeInNonCapturingCatch
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\LogicException) {
            $closure = static function (): void {
                throw new \RuntimeException('closure');
            };
        }
    }
}
