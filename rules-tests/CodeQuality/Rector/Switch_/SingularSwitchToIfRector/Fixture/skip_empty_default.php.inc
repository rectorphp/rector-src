<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class SkipEmptyDefault
{
    public function run($value)
    {
        switch ($value) {
            default:
                break; // nothing to do
        }
    }
}
