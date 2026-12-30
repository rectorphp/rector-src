<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector\Fixture;

use Carbon\CarbonInterface;

final class SkipAnotherType
{
    public function run($date)
    {
        return $date->formatLocalized('%d');
    }
}
