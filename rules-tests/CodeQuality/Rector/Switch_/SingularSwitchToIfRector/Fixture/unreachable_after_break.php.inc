<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class UnreachableAfterBreak
{
    public function run($value)
    {
        switch ($value) {
            case 100:
                echo 'hundred';
                break;
                echo 'never';
        }

        switch ($value) {
            default:
                echo 'any';
                break;
                echo 'never';
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class UnreachableAfterBreak
{
    public function run($value)
    {
        if ($value == 100) {
            echo 'hundred';
        }

        echo 'any';
    }
}

?>
