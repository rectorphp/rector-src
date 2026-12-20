<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

interface DynamicArrayCallableAwareInterface
{
}

abstract class SkipDynamicArrayCallableOnThisNarrowedToInterface
{
    public function run(array $items, string $method)
    {
        if ($this instanceof DynamicArrayCallableAwareInterface) {
            return array_map([$this, $method], $items);
        }

        return [];
    }

    private function getDefaultIndent()
    {
        return '    ';
    }
}
