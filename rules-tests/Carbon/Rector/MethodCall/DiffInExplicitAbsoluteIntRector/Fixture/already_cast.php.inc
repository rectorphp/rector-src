<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class AlreadyCast
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        return (int) $start->diffInHours($end);
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class AlreadyCast
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        return (int) $start->diffInHours($end, true);
    }
}

?>
