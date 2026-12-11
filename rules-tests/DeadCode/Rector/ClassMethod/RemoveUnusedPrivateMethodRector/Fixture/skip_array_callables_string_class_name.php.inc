<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipArrayCallablesStringClassName
{
    public function run()
    {
        $array  = [3, 2, 1];

        usort($array, ['Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture\SkipArrayCallablesStringClassName', 'sort']);

        return $array;
    }

    private static function sort($a, $b)
    {
        return $a <=> $b;
    }
}
