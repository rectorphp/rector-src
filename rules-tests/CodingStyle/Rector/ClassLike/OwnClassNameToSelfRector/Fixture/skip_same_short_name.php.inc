<?php

namespace Rector\Tests\CodingStyle\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SkipSameShortName
{
    public function run(\SkipSameShortName $value): string
    {
        return \SkipSameShortName::class;
    }
}
