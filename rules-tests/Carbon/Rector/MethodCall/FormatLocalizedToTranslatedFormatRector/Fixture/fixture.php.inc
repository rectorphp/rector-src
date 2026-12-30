<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class Fixture
{
    public function run(CarbonInterface $date)
    {
        return $date->formatLocalized('%A %d %B %Y');
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class Fixture
{
    public function run(CarbonInterface $date)
    {
        return $date->translatedFormat('l d F Y');
    }
}

?>
