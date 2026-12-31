<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipBoundByBindParam
{
    private ?\PDOStatement $statement = null;

    public function nullableProperty()
    {
        $name = 'first';
        $this->statement->bindParam(':name', $name);
        $name = 'second';
        $this->statement->execute();
    }

    public function pdo(\PDOStatement $statement)
    {
        $name = 'first';
        $statement->bindParam(':name', $name);
        $name = 'second';
        $statement->execute();
    }

    public function mysqliFunction(\mysqli_stmt $statement)
    {
        $name = '';
        mysqli_stmt_bind_param($statement, 's', $name);
        $name = 'second';
        mysqli_stmt_execute($statement);
    }

    public function mysqliPrepared(\mysqli $mysqli)
    {
        $statement = $mysqli->prepare('UPDATE users SET name = ?');
        $name = '';
        $statement->bind_param('s', $name);
        $name = 'second';
        $statement->execute();
    }

    public function mysqliVariadic(\mysqli_stmt $statement)
    {
        $name = '';
        $id = 0;
        $statement->bind_param('si', $name, $id);
        $name = 'second';
        $id = 2;
        $statement->execute();
    }
}
