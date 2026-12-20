<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

final class SkipReadByMethodCalledBeforeAssign
{
    private bool $ready = false;

    public function __construct()
    {
        $this->boot();
        $this->ready = true;
    }

    private function boot(): void
    {
        if ($this->ready) {
            throw new \LogicException('Already booted.');
        }
    }
}
