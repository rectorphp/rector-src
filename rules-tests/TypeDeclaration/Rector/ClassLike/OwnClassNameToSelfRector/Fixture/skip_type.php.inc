<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipType
{
    private ?SkipType $parent = null;

    public function run(SkipType $value): SkipType
    {
        return $value;
    }
}
