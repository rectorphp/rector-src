<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class SkipStaticPropertyChangedByInclude
{
    private static ?array $config = null;

    public static function get(string $directory): array
    {
        if (self::$config === null) {
            include $directory . '/config.php';
        }

        if (self::$config === null) {
            throw new \RuntimeException('Config is missing');
        }

        return self::$config;
    }
}
