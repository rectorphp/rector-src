<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class SkipValueUsedAfterBlock
{
    public function run(array $prices, bool $print)
    {
        $price = 0;
        if ($print) {
            $found = null;
            foreach ($prices as $price) {
                if ($price > 100) {
                    $found = $price;
                    break;
                }
            }

            echo $found;
        }

        return $price;
    }
}
