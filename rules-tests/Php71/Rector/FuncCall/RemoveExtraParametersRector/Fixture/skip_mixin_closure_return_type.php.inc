<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

use Closure;

final class SkipMixinClosureReturnType
{
    public function leftJoin(): Closure
    {
        return function (string $table) {
            return $this->newJoinClause($table, 'left');
        };
    }

    public function newJoinClause(): Closure
    {
        $closure = function (string $table, string $type) {
            return $type . ' join ' . $table;
        };

        return $closure;
    }

    public function rightJoin(): Closure
    {
        return function (string $table) {
            return $this->firstClassCallable($table, 'right');
        };
    }

    public function firstClassCallable(): Closure
    {
        return $this->createJoin(...);
    }

    private function createJoin(string $table, string $type): string
    {
        return $type . ' join ' . $table;
    }
}
