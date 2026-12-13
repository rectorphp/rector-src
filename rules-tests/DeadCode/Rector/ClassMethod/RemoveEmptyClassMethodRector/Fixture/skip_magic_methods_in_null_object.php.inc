<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

/**
 * Accepts any call and does nothing
 */
class SkipMagicMethodsInNullObject
{
    public function __call($name, $arguments)
    {
    }

    public static function __callStatic($name, $arguments)
    {
    }

    public function __get($name)
    {
    }

    public function __set($name, $value)
    {
    }

    public function __unset($name)
    {
    }
}
