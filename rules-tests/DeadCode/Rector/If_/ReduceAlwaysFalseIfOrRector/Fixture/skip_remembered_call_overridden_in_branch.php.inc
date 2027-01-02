<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class SkipRememberedCallOverriddenInBranch
{
    private $pdo;

    public function createUser(string $name, int $limit, bool $isForced)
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
