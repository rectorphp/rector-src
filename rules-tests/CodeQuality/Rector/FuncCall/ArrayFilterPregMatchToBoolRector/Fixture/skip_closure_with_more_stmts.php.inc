<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class SkipClosureWithMoreStmts
{
    public function run(array $names)
    {
        return array_filter($names, function (string $name) {
            if ($name === '') {
                return 0;
            }

            return preg_match('#^a#', $name);
        });
    }
}
