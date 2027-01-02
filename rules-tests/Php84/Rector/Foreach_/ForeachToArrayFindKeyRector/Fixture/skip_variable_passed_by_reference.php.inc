<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class SkipVariablePassedByReference
{
    public function run(array $items, int $counter)
    {
        $found = null;
        foreach ($items as $key => $item) {
            if ($this->isMatch($item, $counter)) {
                $found = $key;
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
