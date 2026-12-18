<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipAnonymousClass
{
    public function run()
    {
        return new class() {
            public function run(SkipAnonymousClass $value): string
            {
                return SkipAnonymousClass::class;
            }
        };
    }
}
