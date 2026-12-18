<?php

declare(strict_types=1);

use Rector\CodingStyle\Rector\ClassLike\OwnClassNameToSelfRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([OwnClassNameToSelfRector::class]);
