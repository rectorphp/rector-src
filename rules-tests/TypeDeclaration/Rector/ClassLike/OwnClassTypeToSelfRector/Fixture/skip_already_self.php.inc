<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class SkipAlreadySelf
{
    public function run(self $value, self|SkipAlreadySelf $another): static
    {
        return $this;
    }
}
