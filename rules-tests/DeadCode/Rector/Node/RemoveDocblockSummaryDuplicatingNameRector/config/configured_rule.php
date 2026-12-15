<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector;

return RectorConfig::configure()
    ->withRules([RemoveDocblockSummaryDuplicatingNameRector::class]);
