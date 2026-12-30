<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class UsePrevAssignVarNewObject
{
    public $access;

    public function run()
    {
        $this->access = $access = (object) ['allowed' => true];
        $first = $second = function () {
            return 1;
        };
        $third = $fourth = fn () => 1;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class UsePrevAssignVarNewObject
{
    public $access;

    public function run()
    {
        $this->access = (object) ['allowed' => true];
        $access = $this->access;
        $first = function () {
            return 1;
        };
        $second = $first;
        $third = fn () => 1;
        $fourth = $third;
    }
}

?>
