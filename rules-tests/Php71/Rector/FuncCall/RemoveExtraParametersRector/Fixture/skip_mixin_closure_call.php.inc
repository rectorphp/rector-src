<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

use Closure;

/**
 * Its closures are bound to another object, e.g. with Builder::mixin() of Laravel,
 * where $this->newJoinClause() calls the closure that newJoinClause() returns
 */
final class SkipMixinClosureCall
{
    public function leftJoin(): Closure
    {
        return function (string $table) {
            return $this->newJoinClause($table, 'left');
        };
    }

    public function newJoinClause(): Closure
    {
        return function (string $table, string $type) {
            return $type . ' join ' . $table;
        };
    }

    public function joinWithConditions()
    {
        return function ($join) {
            $this->applyConditions($join);

            return $join;
        };
    }

    public function applyConditions()
    {
        return function ($join) {
            $join->conditions[] = 'deleted_at is null';
        };
    }
}
