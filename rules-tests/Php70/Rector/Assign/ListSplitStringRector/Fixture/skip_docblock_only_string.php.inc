<?php

namespace Rector\Tests\Php70\Rector\Assign\ListSplitStringRector\Fixture;

final class SkipDocblockOnlyString
{
    /**
     * @param string $value
     */
    public function run($value)
    {
        list($foo) = $value;

        return $foo;
    }
}
