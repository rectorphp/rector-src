<?php

namespace Rector\Tests\Php80\Rector\Identical\StrEndsWithRector\Fixture;

final class SubstrCompareDefaultOptions
{
    public function run(string $haystack, string $needle)
    {
        $nullLength = substr_compare($haystack, $needle, -strlen($needle), null) === 0;
        $caseSensitive = substr_compare($haystack, $needle, -strlen($needle), null, false) === 0;
        $namedCaseSensitive = substr_compare($haystack, $needle, -strlen($needle), case_insensitive: false) === 0;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Identical\StrEndsWithRector\Fixture;

final class SubstrCompareDefaultOptions
{
    public function run(string $haystack, string $needle)
    {
        $nullLength = str_ends_with($haystack, $needle);
        $caseSensitive = str_ends_with($haystack, $needle);
        $namedCaseSensitive = str_ends_with($haystack, $needle);
    }
}

?>
