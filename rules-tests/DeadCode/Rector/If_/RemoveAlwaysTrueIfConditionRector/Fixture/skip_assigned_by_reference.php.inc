<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipAssignedByReference
{
    /** @var array<string, bool> */
    private array $methods = [];

    /** @var array<string, bool> */
    private array $cache = [];

    public function isAllowed(string $method): bool
    {
        $result = &$this->cache[$method];
        assert(is_bool($result) || $result === null);
        if (isset($result)) {
            return $result;
        }

        return $result = isset($this->methods[$method]);
    }
}
