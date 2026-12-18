<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipSameShortName
{
    public function run(\SkipSameShortName $value): string
    {
        return \SkipSameShortName::class;
    }
}
