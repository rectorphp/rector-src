<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([MergeAssignAndCoalesceAssignRector::class]);
