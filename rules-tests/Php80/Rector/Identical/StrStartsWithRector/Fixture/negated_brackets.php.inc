<?php

namespace Rector\Tests\Php80\Rector\Identical\StrStartsWithRector\Fixture;

class NegatedBrackets
{
    public function run($haystack, $needle)
    {
        return !(strpos($haystack, $needle) === 0);
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Identical\StrStartsWithRector\Fixture;

class NegatedBrackets
{
    public function run($haystack, $needle)
    {
        return !str_starts_with($haystack, $needle);
    }
}

?>
