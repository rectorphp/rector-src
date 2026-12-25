<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class SkipIfWithSideEffect
{
    private int $count = 0;

    public function run($value, string $file, ?array $items)
    {
        if ($value++) {
        }

        if (--$this->count) {
        }

        if ($items ??= []) {
        }

        if (include $file) {
        }

        if (print $value) {
        }

        if (isset($items[$value++])) {
        }

        return [$value, $items];
    }
}
