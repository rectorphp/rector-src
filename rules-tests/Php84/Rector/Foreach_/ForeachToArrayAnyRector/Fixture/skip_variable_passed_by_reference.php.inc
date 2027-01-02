<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class SkipVariablePassedByReference
{
    public function run(array $items, int $counter)
    {
        $found = false;
        foreach ($items as $item) {
            if ($this->isMatch($item, $counter)) {
                $found = true;
                break;
            }
        }

        return $found;
    }

    public function earlyReturn(array $items, int $counter): bool
    {
        foreach ($items as $item) {
            if ($this->isMatch($item, $counter)) {
                return true;
            }
        }

        return false;
    }

    private function isMatch($item, int &$counter): bool
    {
        ++$counter;

        return $counter > 2;
    }
}
