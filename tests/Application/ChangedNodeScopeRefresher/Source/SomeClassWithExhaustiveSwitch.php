<?php

declare(strict_types=1);

namespace Rector\Tests\Application\ChangedNodeScopeRefresher\Source;

final class SomeClassWithExhaustiveSwitch
{
    public function run(iterable $items): \Iterator
    {
        switch (true) {
            case $items instanceof \Iterator:
                return $items;
            case $items instanceof \Traversable:
                return new \IteratorIterator($items);
            case is_array($items):
                return new \ArrayIterator($items);
        }

        throw new \LogicException('Not an expected iterable type');
    }
}
