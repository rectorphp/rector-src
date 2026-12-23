<?php

namespace Rector\Tests\Php80\Rector\Ternary\GetDebugTypeRector\Fixture;

final class SkipGettypeWithoutArgs
{
    public function run(object $value)
    {
        return is_object($value) ? $value::class : gettype();
    }
}
