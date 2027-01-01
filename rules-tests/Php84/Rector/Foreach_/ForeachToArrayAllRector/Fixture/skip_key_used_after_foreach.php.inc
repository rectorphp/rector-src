<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class SkipKeyUsedAfterForeach
{
    public function run(array $prices)
    {
        $isValid = true;
        foreach ($prices as $position => $price) {
            if ($price < 0) {
                $isValid = false;
                break;
            }
        }

        if (! $isValid) {
            return 'Invalid price at position ' . $position;
        }

        return 'Valid';
    }
}
