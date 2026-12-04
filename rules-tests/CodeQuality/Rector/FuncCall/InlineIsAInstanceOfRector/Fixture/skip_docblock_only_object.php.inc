<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\InlineIsAInstanceOfRector\Fixture;

final class SkipDocblockOnlyObject
{
    /**
     * @param \DateTime $value
     */
    public function run($value)
    {
        return is_a($value, \DateTimeInterface::class);
    }
}
