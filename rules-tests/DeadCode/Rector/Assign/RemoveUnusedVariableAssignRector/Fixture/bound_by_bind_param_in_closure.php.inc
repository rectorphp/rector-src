<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class BoundByBindParamInClosure
{
    public function run(\PDOStatement $statement)
    {
        $bind = function () use ($statement) {
            $statement->bindParam(':id', $id);
        };

        $id = 5;

        $bind();
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class BoundByBindParamInClosure
{
    public function run(\PDOStatement $statement)
    {
        $bind = function () use ($statement) {
            $statement->bindParam(':id', $id);
        };

        $bind();
    }
}

?>
