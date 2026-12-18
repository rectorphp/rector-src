<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

trait SkipTrait
{
    public function run(): string
    {
        return SkipTrait::class;
    }
}
