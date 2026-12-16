<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\FixturePhp82;

final class SkipNull
{
    public function run()
    {
        return fn () => null;
    }
}
