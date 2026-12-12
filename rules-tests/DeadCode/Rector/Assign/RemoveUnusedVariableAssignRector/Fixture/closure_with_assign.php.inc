<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class ClosureWithAssign
{
    public function run()
    {
        $unused = function (int $value) {
            $result = $value;
            return ++$result;
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class ClosureWithAssign
{
    public function run()
    {
    }
}

?>
