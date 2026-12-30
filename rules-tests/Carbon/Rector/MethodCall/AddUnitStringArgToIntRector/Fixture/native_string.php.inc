<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class NativeString
{
    public function run(CarbonInterface $date, string $hours)
    {
        return $date->addHours($hours);
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector\Fixture;

use Carbon\CarbonInterface;

final class NativeString
{
    public function run(CarbonInterface $date, string $hours)
    {
        return $date->addHours((int) $hours);
    }
}

?>
