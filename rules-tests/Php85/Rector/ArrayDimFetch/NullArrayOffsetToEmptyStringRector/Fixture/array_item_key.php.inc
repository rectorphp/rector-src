<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class ArrayItemKey
{
    public function run(?string $name)
    {
        return [
            null => 'first',
            $name => 'second',
        ];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class ArrayItemKey
{
    public function run(?string $name)
    {
        return [
            '' => 'first',
            $name ?? '' => 'second',
        ];
    }
}

?>
