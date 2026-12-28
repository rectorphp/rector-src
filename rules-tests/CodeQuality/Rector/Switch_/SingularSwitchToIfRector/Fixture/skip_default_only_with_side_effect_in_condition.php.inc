<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class SkipDefaultOnlyWithSideEffectInCondition
{
    public function run(\Iterator $iterator)
    {
        switch ($iterator->next()) {
            default:
                return $iterator->current();
        }
    }
}
