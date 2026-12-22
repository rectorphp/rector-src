<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class SkipStaticInNonFinalClass
{
    public function withName(string $name): static
    {
        return clone $this;
    }
}
