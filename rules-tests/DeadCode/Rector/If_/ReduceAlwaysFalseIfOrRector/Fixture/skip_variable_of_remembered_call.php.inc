<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class SkipVariableOfRememberedCall
{
    private $pdo;

    public function createUser(string $name, int $limit)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        if ($userData !== false || $limit > 50) {
            return 'created';
        }

        return 'failed';
    }

    public function getUserData(string $name)
    {
        return $this->query('SELECT * FROM user');
    }

    private function query(string $query)
    {
        return $this->pdo->query($query);
    }
}
