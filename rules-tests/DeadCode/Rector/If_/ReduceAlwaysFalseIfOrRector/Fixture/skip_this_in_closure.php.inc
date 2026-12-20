<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

/**
 * A mixin, e.g. Relation::mixin(new SkipThisInClosure()):
 * the closure is bound to another object, so $this is not this class
 */
final class SkipThisInClosure
{
    public function getKey(): \Closure
    {
        return function () {
            if ($this instanceof \ArrayObject || $this instanceof \ArrayIterator) {
                return $this->count();
            }

            return null;
        };
    }
}
