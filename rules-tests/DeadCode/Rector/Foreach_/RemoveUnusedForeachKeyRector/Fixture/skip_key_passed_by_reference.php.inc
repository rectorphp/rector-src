<?php

namespace Rector\Tests\DeadCode\Rector\Foreach_\RemoveUnusedForeachKeyRector\Fixture;

final class SkipKeyPassedByReference
{
    public function run(\PDOStatement $statement, array $values)
    {
        $statement->bindParam(':id', $id);

        foreach ($values as $id => $value) {
            $statement->execute();
        }
    }

    public function namedArgument(\PDOStatement $statement, array $values)
    {
        $statement->bindParam(param: ':id', var: $id);

        foreach ($values as $id => $value) {
            $statement->execute();
        }
    }
}
