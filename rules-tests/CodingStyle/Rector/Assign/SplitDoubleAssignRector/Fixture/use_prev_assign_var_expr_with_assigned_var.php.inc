<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class UsePrevAssignVarExprWithAssignedVar
{
    public function run(int $position, int $length)
    {
        $position = $copied = $position + $length;

        $end = $length = $length + 1;

        return [$position, $copied, $end, $length];
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class UsePrevAssignVarExprWithAssignedVar
{
    public function run(int $position, int $length)
    {
        $position = $position + $length;
        $copied = $position;
        $end = $length + 1;
        $length = $length + 1;
        return [$position, $copied, $end, $length];
    }
}

?>
