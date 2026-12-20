<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

final class SkipMixinClosureStaticCall
{
    public static function leftJoin()
    {
        return function (string $table) {
            return static::newJoinClause($table, 'left');
        };
    }

    public static function rightJoin()
    {
        return function (string $table) {
            return self::newJoinClause($table, 'right');
        };
    }

    public static function newJoinClause()
    {
        return function (string $table, string $type) {
            return $type . ' join ' . $table;
        };
    }
}
