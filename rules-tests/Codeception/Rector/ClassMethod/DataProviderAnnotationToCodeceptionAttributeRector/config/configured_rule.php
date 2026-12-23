<?php

declare(strict_types=1);

use Rector\Codeception\Rector\ClassMethod\DataProviderAnnotationToCodeceptionAttributeRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(DataProviderAnnotationToCodeceptionAttributeRector::class);
};
