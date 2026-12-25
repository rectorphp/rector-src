<?php

namespace Rector\Tests\Php85\Rector\Class_\WakeupToUnserializeRector\Fixture;

final class SkipReturnValue
{
    private $id;

    public function __wakeup()
    {
        return $this->id = 1;
    }
}
