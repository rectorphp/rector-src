<?php

declare(strict_types=1);

use Rector\Carbon\Rector\MethodCall\AddUnitStringArgToIntRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([AddUnitStringArgToIntRector::class]);
