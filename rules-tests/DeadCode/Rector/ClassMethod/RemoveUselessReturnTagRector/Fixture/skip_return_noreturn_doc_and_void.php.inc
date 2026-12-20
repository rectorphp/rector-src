<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Exception;

class SkipReturnNoreturnDocAndVoid
{
    /**
     * @return noreturn
     */
    function foo(): void
    {
        throw new Exception();
    }
}
