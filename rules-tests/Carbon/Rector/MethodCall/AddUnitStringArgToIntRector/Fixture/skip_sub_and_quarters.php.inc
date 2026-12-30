<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipSubAndQuarters
{
    public function run(CarbonInterface $date, string $value)
    {
        $date->subDays($value);

        return $date->addQuarters($value);
    }
}
