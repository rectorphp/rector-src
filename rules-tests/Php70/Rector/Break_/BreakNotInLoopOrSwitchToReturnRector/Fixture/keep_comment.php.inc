<?php

namespace Rector\Tests\Php70\Rector\Break_\BreakNotInLoopOrSwitchToReturnRector\Fixture;

final class KeepComment
{
    public function run()
    {
        if (true) {
            // nothing else to do
            break;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php70\Rector\Break_\BreakNotInLoopOrSwitchToReturnRector\Fixture;

final class KeepComment
{
    public function run()
    {
        if (true) {
            // nothing else to do
            return;
        }
    }
}

?>
