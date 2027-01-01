<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class SkipPropertyKey
{
    public $position;

    public function run(array $prices)
    {
        $found = true;
        foreach ($prices as $this->position => $price) {
            if ($price > 100) {
                $found = false;
                break;
            }
        }

        return $found;
    }
}
