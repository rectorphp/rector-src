<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([ArrayFilterPregMatchToBoolRector::class]);
