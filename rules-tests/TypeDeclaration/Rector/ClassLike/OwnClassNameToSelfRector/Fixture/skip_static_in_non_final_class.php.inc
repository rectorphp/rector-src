<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipStaticInNonFinalClass
{
    public const string NAME = 'name';

    public static function create(): static
    {
        return new static();
    }

    public function isSame(object $other): bool
    {
        return $other instanceof static && static::NAME === 'name';
    }
}
