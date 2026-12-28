<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipCloneWithCloneMethod
{
    public function run(): void
    {
        $copy = clone $this;
    }

    public function __clone()
    {
        throw new \LogicException('Cloning is not allowed');
    }
}
