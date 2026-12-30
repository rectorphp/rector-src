<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipExplicitAbsolute
{
    public function run(CarbonInterface $start, CarbonInterface $end)
    {
        $signed = $start->diffInDays($end, false);

        return $start->diffInDays($end, true);
    }
}
