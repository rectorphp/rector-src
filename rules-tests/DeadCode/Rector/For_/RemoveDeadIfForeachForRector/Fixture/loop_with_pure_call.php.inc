<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class LoopWithPureCall
{
    public function run(array $items)
    {
        for ($i = 0, $count = count($items); $i < $count; ++$i);
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class LoopWithPureCall
{
    public function run(array $items)
    {
    }
}

?>
