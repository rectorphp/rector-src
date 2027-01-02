<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class SkipUsedInNextLoopIteration
{
    /**
     * @param string[] $items
     */
    public function run(array $items): int
    {
        $count = 0;
        $previousItem = null;

        foreach ($items as $item) {
            if ($previousItem === 'a') {
                ++$count;
            }

            $previousItem = $item;

            if ($item === 'b') {
                $count += strlen($previousItem);
            }
        }

        return $count;
    }
}
