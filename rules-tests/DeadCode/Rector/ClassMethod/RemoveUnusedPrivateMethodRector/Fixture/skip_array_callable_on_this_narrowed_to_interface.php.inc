<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

interface ArrayCallableAwareInterface
{
}

abstract class SkipArrayCallableOnThisNarrowedToInterface
{
    public function run(array $items)
    {
        if ($this instanceof ArrayCallableAwareInterface) {
            return array_map([$this, 'getDefaultIndent'], $items);
        }

        return [];
    }

    private function getDefaultIndent()
    {
        return '    ';
    }
}
