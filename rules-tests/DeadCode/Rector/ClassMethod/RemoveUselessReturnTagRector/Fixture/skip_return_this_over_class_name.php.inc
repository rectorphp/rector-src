<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

class SkipReturnThisOverClassName
{
    /**
     * @return $this
     */
    public function setName(string $name): SkipReturnThisOverClassName
    {
        return $this;
    }
}
