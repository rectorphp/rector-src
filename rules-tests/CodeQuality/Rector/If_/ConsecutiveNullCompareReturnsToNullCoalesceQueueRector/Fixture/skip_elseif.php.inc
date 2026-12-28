<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ConsecutiveNullCompareReturnsToNullCoalesceQueueRector\Fixture;

final class SkipElseif
{
    public function run(?string $name, ?string $title)
    {
        if ($name !== null) {
            return $name;
        } elseif ($title === 'default') {
            return 'other';
        }

        if ($title !== null) {
            return $title;
        }

        return null;
    }
}
