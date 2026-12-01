<?php

namespace Rector\Tests\Php74\Rector\Closure\ClosureToArrowFunctionRector\Fixture;

const GLOBAL_CALLBACK = static function (int $value): int {
    return $value;
};

final class SkipInsideConstExpr
{
    public const \Closure DISPATCH = static function (int $value): int {
        return $value;
    };

    public const array CALLBACKS = [
        'first' => static function (int $value): int {
            return $value;
        },
    ];

    public \Closure $property = static function (int $value): int {
        return $value;
    };

    public function run(\Closure $callback = static function (int $value): int {
        return $value;
    }) {
        static $cached = static function (int $value): int {
            return $value;
        };
    }
}
