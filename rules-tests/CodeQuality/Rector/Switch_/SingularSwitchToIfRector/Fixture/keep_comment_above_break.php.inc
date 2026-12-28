<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class KeepCommentAboveBreak
{
    public function run(int $value)
    {
        switch ($value) {
            case 100:
                echo 'a';
                // nothing else to do
                break;
        }

        switch ($value) {
            default:
                echo 'b';
                // nothing else to do
                break;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class KeepCommentAboveBreak
{
    public function run(int $value)
    {
        if ($value === 100) {
            echo 'a';
            // nothing else to do
        }
        echo 'b';
        // nothing else to do
    }
}

?>
