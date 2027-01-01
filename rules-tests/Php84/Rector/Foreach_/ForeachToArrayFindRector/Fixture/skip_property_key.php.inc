<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class SkipPropertyKey
{
    public $position;

    public function run(array $prices)
    {
        $found = null;
        foreach ($prices as $this->position => $price) {
            if ($price > 100) {
                $found = $price;
                break;
            }
        }

        return $found;
    }
}
