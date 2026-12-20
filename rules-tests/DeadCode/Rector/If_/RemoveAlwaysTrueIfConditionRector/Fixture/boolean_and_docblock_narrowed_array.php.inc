<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class BooleanAndDocblockNarrowedArray
{
    /**
     * @param string[] $items
     */
    public function run(array $items, int $number)
    {
        if ($items !== null && $number > 50) {
            return 'yes';
        }

        return 'no';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class BooleanAndDocblockNarrowedArray
{
    /**
     * @param string[] $items
     */
    public function run(array $items, int $number)
    {
        if ($number > 50) {
            return 'yes';
        }

        return 'no';
    }
}

?>
