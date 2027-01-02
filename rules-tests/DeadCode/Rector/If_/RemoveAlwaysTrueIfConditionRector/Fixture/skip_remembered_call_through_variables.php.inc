<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipRememberedCallThroughVariables
{
    private $pdo;

    public function copied(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        $info = $userData;
        if ($info === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function derived(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        $isCreated = $userData !== false;
        if (! $isCreated) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function reassignedFromItself(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        $userData = $userData ?: null;
        if ($userData === null) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function copiedBeforeOverride(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        $info = $userData;
        $userData = null;
        if ($info === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function coalesceAssign(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = null;
        $userData ??= $this->getUserData($name);
        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function nullsafe(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name) ?: null;
        $id = $userData?->getId();
        if ($id === null) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function usedInClosure(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);

        return function () use ($userData) {
            if ($userData === false) {
                throw new \RuntimeException('User was not created');
            }

            return 'created';
        };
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
