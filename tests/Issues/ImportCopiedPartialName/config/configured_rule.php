<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Tests\Issues\ImportCopiedPartialName\Source\AddDependencyRector;

return RectorConfig::configure()
    ->withImportNames()
    ->withRules([AddDependencyRector::class]);
