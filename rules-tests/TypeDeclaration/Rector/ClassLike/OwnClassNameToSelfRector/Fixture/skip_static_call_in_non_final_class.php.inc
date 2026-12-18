<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipStaticCallInNonFinalClass
{
    public static function create(): static
    {
        return new static();
    }

    public function run()
    {
        // always this class, "self::create()" would create the child class
        return SkipStaticCallInNonFinalClass::create();
    }
}
