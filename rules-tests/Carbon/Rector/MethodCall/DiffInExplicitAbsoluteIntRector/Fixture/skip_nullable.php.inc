<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipNullable
{
    public function run(?CarbonInterface $start, CarbonInterface $end)
    {
        return $start?->diffInDays($end);
    }
}
