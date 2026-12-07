<?php

namespace Rector\Tests\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector\Fixture;

final class SkipRecursiveClosureByReference
{
    public function run(): \Closure
    {
        $walk = function (array $items) use (&$walk): int {
            return count($items) + $walk([]);
        };

        return $walk;
    }
}
