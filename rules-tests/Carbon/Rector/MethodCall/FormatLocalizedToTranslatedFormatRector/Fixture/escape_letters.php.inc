<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class EscapeLetters
{
    public function run(CarbonInterface $date)
    {
        return $date->formatLocalized('%e de %B, 100%% %H:%M');
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class EscapeLetters
{
    public function run(CarbonInterface $date)
    {
        return $date->translatedFormat('j \d\e F, 100% H:i');
    }
}

?>
