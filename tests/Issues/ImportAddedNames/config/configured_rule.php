<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;
use Rector\Renaming\Rector\Name\RenameClassRector;

return RectorConfig::configure()
    ->withConfiguredRule(RenameClassRector::class, [
        'Old\Mailer' => 'Modern\Mailer',
        'Old\Logger' => 'Modern\FileLogger',
        'Old\Finder' => 'PhpParser\NodeFinder',
    ])
    ->withConfiguredRule(RenameFunctionRector::class, [
        'old_function' => 'Modern\new_function',
    ]);
