<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\RemoveSoleValueSprintfRector\Fixture;

final class SkipDocblockOnlyString
{
    /**
     * @param string $value
     */
    public function run($value)
    {
        return sprintf('%s', $value);
    }
}
