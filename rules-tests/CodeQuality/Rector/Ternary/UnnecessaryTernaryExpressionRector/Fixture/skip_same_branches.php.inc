<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class SkipSameBranches
{
    public function run($a, $b)
    {
        $alwaysTrue = $a === $b ? true : true;
        $alwaysFalse = $a === $b ? false : false;

        return [$alwaysTrue, $alwaysFalse];
    }
}
