<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class SkipByRefClosureUse
{
    public function run()
    {
        $value = '43s';

        $callback = function () use (&$value) {
            return $value;
        };

        $value = null;

        return $callback();
    }
}
