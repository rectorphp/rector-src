<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class Fixture
{
    public function run(CarbonInterface $date)
    {
        $date->addMinutes(config('session.lifetime'));
        $date->addDay(env('TRIAL_DAYS', 5));

        return $date->addMonthsNoOverflow(\Illuminate\Support\Facades\Config::get('app.months'));
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class Fixture
{
    public function run(CarbonInterface $date)
    {
        $date->addMinutes((int) config('session.lifetime'));
        $date->addDay((int) env('TRIAL_DAYS', 5));

        return $date->addMonthsNoOverflow((int) \Illuminate\Support\Facades\Config::get('app.months'));
    }
}

?>
