<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipRememberedCallOverriddenInBranch
{
    private $pdo;

    public function overriddenInIf(string $name, bool $isForced)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        if ($isForced) {
            $userData = false;
        }

        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function assignedInIfElse(string $name, bool $isForced)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        if ($isForced) {
            $userData = $this->getUserData($name);
        } else {
            $userData = false;
        }

        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function overriddenInCase(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        switch ($name) {
            case 'admin':
                $userData = false;
                break;
        }

        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function overriddenInTry(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        try {
            $userData = false;
        } catch (\Exception) {
        }

        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function overriddenInLoop(string $name)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        foreach ([$name] as $item) {
            $userData = false;
        }

        if ($userData === false) {
            throw new \RuntimeException('User was not created');
        }

        return 'created';
    }

    public function overriddenInPreviousBranch(string $name, bool $isForced)
    {
        if ($this->getUserData($name) !== false) {
            return 'exists';
        }

        $this->query('INSERT INTO user');

        $userData = $this->getUserData($name);
        if ($isForced) {
            $userData = new \stdClass();
        } else {
            if ($userData === false) {
                throw new \RuntimeException('User was not created');
            }
        }

        return 'created';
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
