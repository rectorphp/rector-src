<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

final class SkipReadByMethodCalledInAssign
{
    private bool $ready = false;

    public function __construct()
    {
        $this->ready = $this->boot();
    }

    private function boot(): bool
    {
        if ($this->ready) {
            throw new \LogicException('Already booted.');
        }

        return true;
    }
}
