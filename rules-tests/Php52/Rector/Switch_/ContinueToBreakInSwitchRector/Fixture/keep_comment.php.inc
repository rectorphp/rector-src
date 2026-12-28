<?php

namespace Rector\Tests\Php52\Rector\Switch_\ContinueToBreakInSwitchRector\Fixture;

final class KeepComment
{
    public function run($value)
    {
        switch ($value) {
            case 1:
                echo 'one';
                // nothing else to do
                continue;
            case 2:
                // same here
                continue 1;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php52\Rector\Switch_\ContinueToBreakInSwitchRector\Fixture;

final class KeepComment
{
    public function run($value)
    {
        switch ($value) {
            case 1:
                echo 'one';
                // nothing else to do
                break;
            case 2:
                // same here
                break;
        }
    }
}

?>
