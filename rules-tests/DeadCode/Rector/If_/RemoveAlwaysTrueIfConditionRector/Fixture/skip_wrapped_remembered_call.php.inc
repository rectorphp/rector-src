<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipWrappedRememberedCall
{
    private $pdo;

    public function createUser(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name) ?: null;
        if ($userData === null) {
            throw new \RuntimeException('User was not created');
        }

        return $userData;
    }

    public function renameUser(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $info = $this->getUserData($name);
        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return $userData;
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
