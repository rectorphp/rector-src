<?php

namespace Rector\Tests\DeadCode\Rector\Foreach_\RemoveUnusedForeachKeyRector\Fixture;

final class SkipKeyUsedAfterBlock
{
    public function run(array $items, bool $print)
    {
        $key = null;
        if ($print) {
            foreach ($items as $key => $item) {
                echo $item;
            }
        }

        return $key;
    }
}
