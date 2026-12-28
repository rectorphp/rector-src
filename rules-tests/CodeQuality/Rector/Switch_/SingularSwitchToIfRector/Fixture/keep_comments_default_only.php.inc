<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class KeepCommentsDefaultOnly
{
    public function run(int $value)
    {
        // check the value
        switch ($value) {
            // always
            default:
                // in body
                return 1000;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class KeepCommentsDefaultOnly
{
    public function run(int $value)
    {
        // check the value
        // always
        // in body
        return 1000;
    }
}

?>
