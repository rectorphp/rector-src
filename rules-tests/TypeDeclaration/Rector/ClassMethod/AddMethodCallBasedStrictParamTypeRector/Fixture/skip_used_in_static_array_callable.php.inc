<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector\Fixture;

final class SkipUsedInStaticArrayCallable
{
    public function run(string $name, array $items)
    {
        self::clean($name);

        $patterns = ['#a#', '#b#'];
        array_walk_recursive($items, [self::class, 'clean']);
    }

    private static function clean($value)
    {
        return is_string($value) ? trim($value) : $value;
    }
}
