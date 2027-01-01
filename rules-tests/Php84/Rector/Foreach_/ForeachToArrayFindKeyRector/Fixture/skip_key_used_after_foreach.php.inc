<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class SkipKeyUsedAfterForeach
{
    public function run(array $prices)
    {
        $foundKey = null;
        foreach ($prices as $position => $price) {
            if ($price > 100) {
                $foundKey = $position;
                break;
            }
        }

        return [$foundKey, $position ?? null];
    }
}
