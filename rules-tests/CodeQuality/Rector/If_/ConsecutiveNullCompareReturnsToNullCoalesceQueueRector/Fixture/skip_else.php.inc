<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ConsecutiveNullCompareReturnsToNullCoalesceQueueRector\Fixture;

final class SkipElse
{
    public function run(?string $name, ?string $title)
    {
        if ($name !== null) {
            return $name;
        } else {
            echo 'no name';
        }

        if ($title !== null) {
            return $title;
        }

        return null;
    }
}
