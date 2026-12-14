<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\SingleInArrayToCompareRector\Fixture;

final class SkipDynamicStrict
{
    public function run(bool $strict, callable $getStrict, array $options)
    {
        $matches = in_array('1', [1], $strict);
        $differs = ! in_array('1', [1], $getStrict());
        $unpacked = in_array('1', [1], ...$options);
    }
}
