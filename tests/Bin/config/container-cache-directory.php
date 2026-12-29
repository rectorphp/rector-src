<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromReturnNewRector;

$cacheDirectory = (string) getenv('RECTOR_CONTAINER_CACHE_TEST_DIRECTORY');

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/../Fixture/ClearCache'])
    ->withCache(
        cacheDirectory: $cacheDirectory . '/files',
        containerCacheDirectory: $cacheDirectory . '/container'
    )
    ->withoutParallel()
    ->withRules([ReturnTypeFromReturnNewRector::class]);
