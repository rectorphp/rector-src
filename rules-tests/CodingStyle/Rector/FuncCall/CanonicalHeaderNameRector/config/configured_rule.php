<?php

declare(strict_types=1);

use Rector\CodingStyle\Rector\FuncCall\CanonicalHeaderNameRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([CanonicalHeaderNameRector::class]);
