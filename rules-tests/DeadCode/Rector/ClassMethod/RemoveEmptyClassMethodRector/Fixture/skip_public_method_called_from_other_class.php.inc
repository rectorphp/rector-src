<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

final class SkipPublicMethodCalledFromOtherClass
{
    public function warmUp()
    {
    }

    public static function reset()
    {
    }
}

final class CallerOfEmptyMethod
{
    public function run(SkipPublicMethodCalledFromOtherClass $object)
    {
        $object->warmUp();
        $object::reset();
    }
}
