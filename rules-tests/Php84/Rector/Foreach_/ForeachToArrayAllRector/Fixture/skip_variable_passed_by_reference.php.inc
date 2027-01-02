<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class SkipVariablePassedByReference
{
    public function run(array $items, int $counter)
    {
        $found = true;
        foreach ($items as $item) {
            if (! $this->isMatch($item, $counter)) {
                $found = false;
                break;
            }
        }

        return $found;
    }

    public function earlyReturn(array $items, int $counter): bool
    {
        foreach ($items as $item) {
            if (! $this->isMatch($item, $counter)) {
                return false;
            }
        }

        return true;
    }

    private function isMatch($item, int &$counter): bool
    {
        ++$counter;

        return $counter > 2;
    }
}
