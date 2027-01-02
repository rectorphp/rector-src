<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class SkipVariablePassedByReference
{
    public function run(array $items, int $counter)
    {
        $found = null;
        foreach ($items as $item) {
            if ($this->isMatch($item, $counter)) {
                $found = $item;
                break;
            }
        }

        return $found;
    }

    private function isMatch($item, int &$counter): bool
    {
        ++$counter;

        return $counter > 2;
    }
}
