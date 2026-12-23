<?php

declare(strict_types=1);

use Rector\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector;
use Rector\Config\RectorConfig;
use Rector\Php84\Rector\Foreach_\ForeachToArrayAllRector;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\Tests\Issues\ScopeNotAvailable\Source\NarrowChecker;
use Rector\ValueObject\PhpVersion;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rules([ForeachToArrayAllRector::class, ArrowFunctionDelegatingCallToFirstClassCallableRector::class]);

    // renames only on a narrowed type, to verify the refreshed case scope keeps the case narrowing
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename(NarrowChecker::class, 'check', 'isValid'),
    ]);

    $rectorConfig->phpVersion(PhpVersion::PHP_84);
};
