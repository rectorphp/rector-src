<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\IsAWithStringWithThirdArgumentRector\Fixture;

final class SkipDocblockOnlyString
{
    /**
     * @param string $value
     */
    public function run($value)
    {
        return is_a($value, \DateTimeInterface::class);
    }
}
