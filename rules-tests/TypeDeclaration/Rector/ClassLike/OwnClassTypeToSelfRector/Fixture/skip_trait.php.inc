<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

trait SkipTrait
{
    public function run(SkipTrait $value): SkipTrait
    {
    }
}
