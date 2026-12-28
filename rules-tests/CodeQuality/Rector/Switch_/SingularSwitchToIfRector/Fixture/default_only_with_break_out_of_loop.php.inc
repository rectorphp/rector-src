<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class DefaultOnlyWithBreakOutOfLoop
{
    public function run(array $items)
    {
        foreach ($items as $item) {
            switch ($item) {
                default:
                    echo $item;
                    break 2;
            }

            echo 'next';
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class DefaultOnlyWithBreakOutOfLoop
{
    public function run(array $items)
    {
        foreach ($items as $item) {
            echo $item;
            break;
            echo 'next';
        }
    }
}

?>
