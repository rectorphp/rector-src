<?php

namespace Rector\Tests\Php72\Rector\FuncCall\ParseStrWithResultArgumentRector\Fixture;

final class SkipFirstClassCallable
{
    public function run()
    {
        parse_str(...);
        $value = get_defined_vars();
    }
}
