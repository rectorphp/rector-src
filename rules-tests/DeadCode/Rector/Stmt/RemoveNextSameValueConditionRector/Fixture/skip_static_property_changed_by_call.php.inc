<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class SkipStaticPropertyChangedByCall
{
    private static ?array $config = null;

    public static function get(): array
    {
        if (self::$config === null) {
            self::load();
        }

        if (self::$config === null) {
            throw new \RuntimeException('Config is missing');
        }

        return self::$config;
    }

    private static function load(): void
    {
        self::$config = ['debug' => true];
    }
}
