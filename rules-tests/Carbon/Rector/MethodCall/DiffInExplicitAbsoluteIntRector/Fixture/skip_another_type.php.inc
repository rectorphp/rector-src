<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipAnotherType
{
    public function run(\DateTimeInterface $start, $end)
    {
        $end->diffInDays($start);

        return $start->diffInDays($end);
    }
}
