<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

/**
 * A mixin: the closure is bound to another object, so $this is not this class
 */
class SkipThisInClosure
{
    public function getKey(): \Closure
    {
        return function () {
            if ($this instanceof SkipThisInClosure) {
                return 1;
            }

            return null;
        };
    }

    public function getNested(bool $flag): \Closure
    {
        return function () use ($flag) {
            if ($this instanceof SkipThisInClosure && $flag) {
                return 1;
            }

            return null;
        };
    }
}
