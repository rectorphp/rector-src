<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class NullLiteral
{
    public function run(array $items)
    {
        return $items[null];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class NullLiteral
{
    public function run(array $items)
    {
        return $items[''];
    }
}

?>
