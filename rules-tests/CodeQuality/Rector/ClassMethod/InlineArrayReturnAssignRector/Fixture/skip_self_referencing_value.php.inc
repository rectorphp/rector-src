<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class SkipSelfReferencingValue
{
    public function run()
    {
        $x = [];
        $x['a'] = 1;
        $x['b'] = $x['a'] + 1;

        return $x;
    }

    public function runWithClosure()
    {
        $x = [];
        $x['a'] = 1;
        $x['b'] = fn () => $x['a'];

        return $x;
    }
}
