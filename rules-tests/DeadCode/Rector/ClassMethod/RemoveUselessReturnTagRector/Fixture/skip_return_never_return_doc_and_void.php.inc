<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Exception;

class SkipReturnNeverReturnDocAndVoid
{
    /**
     * @return never-return
     */
    function foo(): void
    {
        throw new Exception();
    }
}
