<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class SkipKeyUsedAfterForeach
{
    public function run(array $prices)
    {
        $found = false;
        foreach ($prices as $position => $price) {
            if ($price > 100) {
                $found = true;
                break;
            }
        }

        if ($found) {
            unset($prices[$position]);
        }

        return $prices;
    }
}
