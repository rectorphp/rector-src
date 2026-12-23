<?php

namespace Rector\Tests\CodingStyle\Rector\String_\UseClassKeywordForClassNameResolutionRector\Fixture;

final class SkipGlobalClassWithLeadingBackslash
{
    public function run(): string
    {
        return 'namespace App; $callback = \\Closure::bind($function, null);';
    }
}
