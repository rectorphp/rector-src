<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class SkipNegatedThisInClosure
{
    public function getKey(): \Closure
    {
        return function () {
            if (! $this instanceof SkipNegatedThisInClosure || $this instanceof \ArrayIterator) {
                return 1;
            }

            return null;
        };
    }

    public function getNested(bool $flag): \Closure
    {
        return function () use ($flag) {
            if (($this instanceof \ArrayObject && $flag) || $this instanceof \ArrayIterator) {
                return 1;
            }

            return null;
        };
    }
}
