<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class VariableOfCall
{
    public function freshCall()
    {
        $user = $this->createUser();
        if ($user instanceof \stdClass) {
            return $user->name;
        }

        return null;
    }

    public function anotherCallRemembered(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $user = $this->createUser();
        if ($user !== null) {
            return $user->name;
        }

        return null;
    }

    public function assignedLater(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $user = $this->findUser($name);
        $user = new \stdClass();
        if ($user !== null) {
            return $user;
        }

        return null;
    }

    public function newWithRememberedCallInArg(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $users = new \ArrayObject([$this->findUser($name)]);
        if ($users instanceof \ArrayObject) {
            return $users;
        }

        return null;
    }

    private function createUser(): \stdClass
    {
        return new \stdClass();
    }

    private function findUser(string $name)
    {
        return $GLOBALS['users'][$name] ?? null;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class VariableOfCall
{
    public function freshCall()
    {
        $user = $this->createUser();
        return $user->name;

        return null;
    }

    public function anotherCallRemembered(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $user = $this->createUser();
        return $user->name;

        return null;
    }

    public function assignedLater(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $user = $this->findUser($name);
        $user = new \stdClass();
        return $user;

        return null;
    }

    public function newWithRememberedCallInArg(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $users = new \ArrayObject([$this->findUser($name)]);
        return $users;

        return null;
    }

    private function createUser(): \stdClass
    {
        return new \stdClass();
    }

    private function findUser(string $name)
    {
        return $GLOBALS['users'][$name] ?? null;
    }
}

?>
