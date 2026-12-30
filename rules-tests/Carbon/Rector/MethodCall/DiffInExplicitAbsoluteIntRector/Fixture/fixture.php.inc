<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class Fixture
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        $days = $start->diffInDays($end);

        return $start->diffInMonths();
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class Fixture
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        $days = (int) $start->diffInDays($end, true);

        return (int) $start->diffInMonths(null, true);
    }
}

?>
