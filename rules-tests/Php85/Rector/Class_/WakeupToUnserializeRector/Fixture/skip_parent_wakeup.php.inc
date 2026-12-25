<?php

namespace Rector\Tests\Php85\Rector\Class_\WakeupToUnserializeRector\Fixture;

final class SkipParentWakeup extends \DateTime
{
    public function __wakeup(): void
    {
        parent::__wakeup();
    }
}
