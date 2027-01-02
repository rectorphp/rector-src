<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipVariableOfRememberedCall
{
    private $pdo;

    public function createUser(string $name)
    {
        if (($info = $this->getUserData($name)) !== false) {
            return $info;
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return $userData;
    }

    public function renameUser(string $name, bool $isRequired): void
    {
        if ($this->getUserData($name) !== false) {
            return;
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        if ($userData === false && $isRequired) {
            throw new \RuntimeException('User was not created');
        }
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
