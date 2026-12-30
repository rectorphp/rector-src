<?php

declare(strict_types=1);

use Rector\Carbon\Rector\MethodCall\FormatLocalizedToTranslatedFormatRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([FormatLocalizedToTranslatedFormatRector::class]);
