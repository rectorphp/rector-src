<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Tests\Bin\Fixture\CacheWritingRector;

require_once __DIR__ . '/../Fixture/CacheWritingRector.php';

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->paths([__DIR__ . '/../Fixture/ClearCache']);
    $rectorConfig->cacheDirectory((string) getenv('RECTOR_CLEAR_CACHE_TEST_DIRECTORY'));
    $rectorConfig->disableParallel();
    $rectorConfig->rules([CacheWritingRector::class]);
};
