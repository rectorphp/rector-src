<?php

namespace Rector\Tests\DeadCode\Rector\Foreach_\RemoveUnusedForeachKeyRector\Fixture;

final class PassedByValueBefore
{
    public function run(\PDOStatement $statement, array $values, int $id)
    {
        $statement->bindValue(':id', $id);

        foreach ($values as $id => $value) {
            echo $value;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Foreach_\RemoveUnusedForeachKeyRector\Fixture;

final class PassedByValueBefore
{
    public function run(\PDOStatement $statement, array $values, int $id)
    {
        $statement->bindValue(':id', $id);

        foreach ($values as $value) {
            echo $value;
        }
    }
}

?>
