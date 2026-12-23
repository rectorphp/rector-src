<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

#[SomeCallbackAttribute('self::viaClassAttribute')]
final class SkipStringCallables
{
    public function run(array $values): array
    {
        $static = static::class;

        return [
            array_map(self::class . '::viaClassConstant', $values),
            array_map(__CLASS__ . '::viaMagicConstant', $values),
            array_map(
                'Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture\SkipStringCallables::viaClassName',
                $values
            ),
            array_map("{$static}::viaVariable", $values),
            array_map(self::class . '::' . 'viaSplitString', $values),
            array_map(__NAMESPACE__ . '\\SkipStringCallables::viaPartialClassName', $values),
            array_map('static::viaStaticKeyword', $values),
        ];
    }

    private static function viaClassConstant($value)
    {
        return $value;
    }

    private static function viaMagicConstant($value)
    {
        return $value;
    }

    private static function viaClassName($value)
    {
        return $value;
    }

    private static function viaVariable($value)
    {
        return $value;
    }

    private static function viaSplitString($value)
    {
        return $value;
    }

    private static function viaPartialClassName($value)
    {
        return $value;
    }

    private static function viaStaticKeyword($value)
    {
        return $value;
    }

    private static function viaClassAttribute($value)
    {
        return $value;
    }
}
