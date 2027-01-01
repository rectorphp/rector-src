<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class SkipPropertyKey
{
    public $position;

    public function run(array $prices)
    {
        $found = false;
        foreach ($prices as $this->position => $price) {
            if ($price > 100) {
                $found = true;
                break;
            }
        }

        return $found;
    }
}
