<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Exception;

class SkipReturnNoReturnDocAndVoid
{
    /**
     * @return no-return
     */
    function foo(): void
    {
        throw new Exception();
    }
}
