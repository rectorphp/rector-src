<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class SkipKeyUsedAfterForeach
{
    public function run(array $prices)
    {
        $found = null;
        foreach ($prices as $position => $price) {
            if ($price > 100) {
                $found = $price;
                break;
            }
        }

        if ($found !== null) {
            unset($prices[$position]);
        }

        return [$found, $prices];
    }
}
