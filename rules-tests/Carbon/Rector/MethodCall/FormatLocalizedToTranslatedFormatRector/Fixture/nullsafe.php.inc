<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class Nullsafe
{
    public function run(?CarbonInterface $date)
    {
        return $date?->formatLocalized('%F');
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class Nullsafe
{
    public function run(?CarbonInterface $date)
    {
        return $date?->translatedFormat('Y-m-d');
    }
}

?>
