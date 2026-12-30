<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class IntResult
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        return $start->diffInWeekdays($end) + $start->diffInWeekendDays($end);
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class IntResult
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        return $start->diffInWeekdays($end, true) + $start->diffInWeekendDays($end, true);
    }
}

?>
