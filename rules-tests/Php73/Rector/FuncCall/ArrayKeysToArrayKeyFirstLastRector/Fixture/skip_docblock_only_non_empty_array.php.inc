<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeysToArrayKeyFirstLastRector\Fixture;

final class SkipDocblockOnlyNonEmptyArray
{
    /**
     * @param non-empty-array $items
     */
    public function run(array $items)
    {
        $firstKey = current(array_keys($items));
        $alsoFirstKey = reset(array_keys($items));
        $lastKey = end(array_keys($items));

        return [$firstKey, $alsoFirstKey, $lastKey];
    }
}

?>
