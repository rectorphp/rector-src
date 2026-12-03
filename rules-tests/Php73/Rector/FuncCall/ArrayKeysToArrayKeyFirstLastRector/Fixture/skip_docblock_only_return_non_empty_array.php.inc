<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeysToArrayKeyFirstLastRector\Fixture;

final class SkipDocblockOnlyReturnNonEmptyArray
{
    public function run(array $items)
    {
        return trim((string) current(array_keys($this->resolveItems($items))));
    }

    /**
     * @return non-empty-array
     */
    private function resolveItems(array $items): array
    {
        return $items;
    }
}

?>
