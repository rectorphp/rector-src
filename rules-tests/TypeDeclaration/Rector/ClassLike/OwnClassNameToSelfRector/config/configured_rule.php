<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector;

return RectorConfig::configure()
    ->withRules([OwnClassNameToSelfRector::class]);
