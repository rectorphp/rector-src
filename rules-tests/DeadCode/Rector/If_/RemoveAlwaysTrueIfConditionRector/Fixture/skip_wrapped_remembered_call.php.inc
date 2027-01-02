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

    public function isCreated(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $isCreated = is_object($this->getUserData($name));
        if ($isCreated === false) {
            throw new \RuntimeException('User was not created');
        }

        return $isCreated;
    }

    public function resolveStatus(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $status = $this->getUserData($name) === false ? 'failed' : 'created';
        if ($status === 'failed') {
            throw new \RuntimeException('User was not created');
        }

        return $status;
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
