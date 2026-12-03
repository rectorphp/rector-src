<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipDocblockOnlyObjectParam
{
    public $value;

    /**
     * @param SkipDocblockOnlyObjectParam $item
     */
    public function run($item)
    {
        return isset($item->value);
    }
}
