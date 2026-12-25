<?php

namespace Rector\Tests\Php85\Rector\FuncCall\OrdSingleByteRector\Fixture;

final class SkipIntParam
{
    public function run(int $value)
    {
        return ord($value);
    }
}
