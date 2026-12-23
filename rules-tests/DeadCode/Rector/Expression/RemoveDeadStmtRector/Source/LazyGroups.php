<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Source;

final class LazyGroups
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
}
