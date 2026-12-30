<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipAnotherType
{
    public function run($date, string $value)
    {
        return $date->addDays($value);
    }
}
