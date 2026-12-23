<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

/**
 * @property string[] $groups
 */
final class SkipDeclaredPropertyWithGetMagic
{
    public ?array $groups = null;

    public function __construct()
    {
        unset($this->groups);
    }

    public function __get(string $name)
    {
        return $this->groups = ['Default'];
    }

    public function __serialize(): array
    {
        // initialize the groups
        $this->groups;

        return (array) $this;
    }
}
