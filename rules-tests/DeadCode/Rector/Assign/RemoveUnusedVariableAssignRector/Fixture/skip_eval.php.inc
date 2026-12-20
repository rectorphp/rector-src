<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipEval
{
    public function run(int $modulo): \Closure
    {
        $class = self::class;
        $n = $modulo;

        return eval('return function (int $x) use ($n, $class) {
            return $class::reduce($x, $n);
        };');
    }

    public static function reduce(int $x, int $n): int
    {
        return $x % $n;
    }
}
