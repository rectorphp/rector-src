<?php

namespace Rector\Tests\CodingStyle\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

trait SkipTrait
{
    public function run(): string
    {
        return SkipTrait::class;
    }
}
