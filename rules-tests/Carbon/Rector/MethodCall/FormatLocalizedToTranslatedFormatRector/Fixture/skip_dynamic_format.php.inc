<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class SkipDynamicFormat
{
    public function run(CarbonInterface $date, string $format)
    {
        return $date->formatLocalized($format);
    }
}
