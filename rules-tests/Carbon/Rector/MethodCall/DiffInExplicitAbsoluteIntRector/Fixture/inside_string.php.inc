<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class InsideString
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        return "{$start->diffInDays($end)} days";
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class InsideString
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        return "{$start->diffInDays($end, true)} days";
    }
}

?>
