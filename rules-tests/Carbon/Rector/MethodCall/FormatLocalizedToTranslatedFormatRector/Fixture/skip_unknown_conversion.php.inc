<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class SkipUnknownConversion
{
    public function run(CarbonInterface $date)
    {
        $date->formatLocalized('%c');

        return $date->formatLocalized('%d %');
    }
}
