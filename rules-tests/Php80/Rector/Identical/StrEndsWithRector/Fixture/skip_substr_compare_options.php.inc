<?php

namespace Rector\Tests\Php80\Rector\Identical\StrEndsWithRector\Fixture;

final class SkipSubstrCompareOptions
{
    public function __construct(private bool $ignoreCase)
    {
    }

    public function run(string $haystack, string $needle)
    {
        $caseInsensitive = substr_compare($haystack, $needle, -strlen($needle), null, $this->ignoreCase) === 0;
        $namedCaseInsensitive = substr_compare($haystack, $needle, -strlen($needle), case_insensitive: $this->ignoreCase) === 0;

        // compares only the first 2 characters of the needle
        $length = substr_compare($haystack, $needle, -strlen($needle), 2) === 0;
    }
}
