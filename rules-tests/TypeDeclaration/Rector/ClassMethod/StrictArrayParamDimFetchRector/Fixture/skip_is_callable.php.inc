<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipIsCallable
{
    public function run($choice, $attr)
    {
        return is_callable($attr) ? $attr($choice) : ($attr[$choice] ?? []);
    }
}
