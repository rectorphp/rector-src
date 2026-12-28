<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class KeepComments
{
    public function run(int $value)
    {
        // check the value
        switch ($value) {
            // the only one
            case 100:
                // in body
                return 1000;
        }

        return 2000;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class KeepComments
{
    public function run(int $value)
    {
        // check the value
        // the only one
        if ($value === 100) {
            // in body
            return 1000;
        }

        return 2000;
    }
}

?>
