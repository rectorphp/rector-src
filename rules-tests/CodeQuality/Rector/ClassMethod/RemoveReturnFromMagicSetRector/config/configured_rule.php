<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(RemoveReturnFromMagicSetRector::class);
};
