<?php

namespace Rector\Tests\Php71\Rector\BinaryOp\BinaryOpBetweenNumberAndStringRector\Fixture;

class SkipComparisonAndLogical
{
    public function run(int $id)
    {
        $a = $id == 'hi';
        $b = $id < 'abc';
        $c = $id <=> 'abc';
        $d = $id && 'yes';
        $e = $id || 'no';
    }
}
