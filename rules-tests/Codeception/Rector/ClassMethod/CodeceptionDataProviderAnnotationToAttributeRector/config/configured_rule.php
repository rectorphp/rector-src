<?php

declare(strict_types=1);

use Rector\Codeception\Rector\ClassMethod\CodeceptionDataProviderAnnotationToAttributeRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(CodeceptionDataProviderAnnotationToAttributeRector::class);
};
