<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipClosure
{
    public function run(): array
    {
        return [
            function (SkipClosure $value) {
                return $value instanceof SkipClosure;
            },
            fn (SkipClosure $value): string => SkipClosure::class,
        ];
    }
}
