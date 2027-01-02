<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class FreshValueAfterRememberedCall
{
    public function rememberedInArg(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);
        $user = $this->createUser($found, $this->findUser($name));
        if ($user instanceof \stdClass) {
            return $user;
        }

        return null;
    }

    public function rememberedInClosure(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);
        $closure = fn () => $found;
        if ($closure instanceof \Closure) {
            return $closure;
        }

        return null;
    }

    public function overriddenCopy(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);
        $user = $found;
        $user = new \stdClass();
        if ($user !== null) {
            return $user;
        }

        return null;
    }

    public function overriddenInSameBranch(string $name, bool $isForced)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);

        if ($isForced) {
            $found = new \stdClass();
            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    private function createUser($previous, $current): \stdClass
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

final class FreshValueAfterRememberedCall
{
    public function rememberedInArg(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);
        $user = $this->createUser($found, $this->findUser($name));
        return $user;

        return null;
    }

    public function rememberedInClosure(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);
        $closure = fn () => $found;
        return $closure;

        return null;
    }

    public function overriddenCopy(string $name)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);
        $user = $found;
        $user = new \stdClass();
        return $user;

        return null;
    }

    public function overriddenInSameBranch(string $name, bool $isForced)
    {
        if ($this->findUser($name) !== null) {
            return null;
        }

        $found = $this->findUser($name);

        if ($isForced) {
            $found = new \stdClass();
            return $found;
        }

        return null;
    }

    private function createUser($previous, $current): \stdClass
    {
        return new \stdClass();
    }

    private function findUser(string $name)
    {
        return $GLOBALS['users'][$name] ?? null;
    }
}

?>
