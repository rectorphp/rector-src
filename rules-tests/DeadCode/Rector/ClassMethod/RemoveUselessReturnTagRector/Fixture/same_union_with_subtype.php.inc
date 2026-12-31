<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

final class SameUnionWithSubtype
{
    /**
     * @return \BackedEnum|\UnitEnum|string
     */
    public function get(): \BackedEnum|\UnitEnum|string
    {
        return '';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

final class SameUnionWithSubtype
{
    public function get(): \BackedEnum|\UnitEnum|string
    {
        return '';
    }
}

?>
