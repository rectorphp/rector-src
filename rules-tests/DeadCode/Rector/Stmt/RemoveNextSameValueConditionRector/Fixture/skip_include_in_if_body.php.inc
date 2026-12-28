<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class SkipIncludeInIfBody
{
    public function run(string $directory): array
    {
        if (! isset($config)) {
            include $directory . '/config.php';
        }

        if (! isset($config)) {
            throw new \RuntimeException('Config is missing');
        }

        return $config;
    }
}
