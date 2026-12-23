<?php

declare(strict_types=1);

use Rector\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector;
use Rector\Config\RectorConfig;
use Rector\Php84\Rector\Foreach_\ForeachToArrayAllRector;
use Rector\ValueObject\PhpVersion;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rules([ForeachToArrayAllRector::class, ArrowFunctionDelegatingCallToFirstClassCallableRector::class]);

    $rectorConfig->phpVersion(PhpVersion::PHP_84);
};
