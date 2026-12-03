<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\ConsistentImplodeRector\Fixture;

class SkipDocblockOnlyString
{
    /**
     * @param string $items
     */
    public function run(array $glue, $items)
    {
        return implode($glue, $items);
    }
}
