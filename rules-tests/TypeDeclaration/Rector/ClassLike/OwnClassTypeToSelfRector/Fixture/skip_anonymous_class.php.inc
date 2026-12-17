<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class SkipAnonymousClass
{
    public function run(): object
    {
        return new class {
            public function create(SkipAnonymousClass $value): SkipAnonymousClass
            {
                return $value;
            }
        };
    }
}
