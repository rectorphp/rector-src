<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Exception;

class SkipReturnNeverReturnsDocAndVoid
{
    /**
     * @return never-returns
     */
    function foo(): void
    {
        throw new Exception();
    }
}
