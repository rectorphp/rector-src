<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

abstract class SkipCallOnUnionWithSelf
{
    public function run(self|\DateTime $another)
    {
        return $another->getDefaultIndent();
    }

    private function getDefaultIndent()
    {
        return '    ';
    }
}
