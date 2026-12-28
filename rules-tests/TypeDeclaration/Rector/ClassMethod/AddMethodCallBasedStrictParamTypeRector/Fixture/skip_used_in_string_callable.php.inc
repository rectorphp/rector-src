<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector\Fixture;

final class SkipUsedInStringCallable
{
    public function run(string $name, array $items)
    {
        self::clean($name);
        self::cleanKey($name);
        self::cleanValue($name);

        array_walk_recursive($items, 'self::clean');
        array_walk_recursive($items, self::class . '::cleanKey');
        array_walk_recursive($items, '\Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector\Fixture\SkipUsedInStringCallable::cleanValue');
    }

    private static function clean($value)
    {
        return is_string($value) ? trim($value) : $value;
    }

    private static function cleanKey($value)
    {
        return is_string($value) ? trim($value) : $value;
    }

    private static function cleanValue($value)
    {
        return is_string($value) ? trim($value) : $value;
    }
}
