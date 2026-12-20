<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

abstract class SkipCallOnNullableSelf
{
    public function run(?self $another)
    {
        return $another->getDefaultIndent();
    }

    private function getDefaultIndent()
    {
        return '    ';
    }
}
