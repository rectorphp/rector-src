<?php

declare(strict_types=1);

use Rector\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([DiffInExplicitAbsoluteIntRector::class]);
