<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector;

return RectorConfig::configure()
    ->withRules([OwnClassTypeToSelfRector::class]);
