<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipNumber
{
    public function run(CarbonInterface $date, int $hours, float $days, $unknown)
    {
        $date->addHours($hours);
        $date->addDays($days);
        $date->addWeeks($unknown);

        return $date->addMinutes((int) config('session.lifetime'));
    }
}
