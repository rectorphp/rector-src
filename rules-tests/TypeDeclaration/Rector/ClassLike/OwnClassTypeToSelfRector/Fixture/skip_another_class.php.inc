<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class SkipAnotherClass
{
    public function run(\Another\SkipAnotherClass $value): \stdClass
    {
    }
}
