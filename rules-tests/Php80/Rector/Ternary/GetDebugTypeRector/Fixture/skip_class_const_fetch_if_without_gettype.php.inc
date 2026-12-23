<?php

namespace Rector\Tests\Php80\Rector\Ternary\GetDebugTypeRector\Fixture;

final class SkipClassConstFetchIfWithoutGettype
{
    public function run(string|object $value)
    {
        return is_object($value) ? $value::class : ltrim($value, '\\');
    }
}
