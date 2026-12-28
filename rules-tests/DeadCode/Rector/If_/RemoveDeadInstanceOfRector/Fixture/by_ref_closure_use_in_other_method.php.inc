<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class ByRefClosureUseInOtherMethod
{
    public function first(): void
    {
        $date = null;
        $callback = function () use (&$date): void {
            $date = new \DateTime();
        };
    }

    public function second(\DateTime $date): void
    {
        if (! $date instanceof \DateTime) {
            return;
        }

        echo $date->format('Y');
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class ByRefClosureUseInOtherMethod
{
    public function first(): void
    {
        $date = null;
        $callback = function () use (&$date): void {
            $date = new \DateTime();
        };
    }

    public function second(\DateTime $date): void
    {
        echo $date->format('Y');
    }
}

?>
