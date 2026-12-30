<?php

namespace Rector\Tests\Carbon\Rector\MethodCall\DiffInExplicitAbsoluteIntRector\Fixture;

use Carbon\CarbonInterface;

final class SkipNamedAndUnpackedArgs
{
    public function run(CarbonInterface $start, array $args)
    {
        $start->diffInDays(absolute: false);
        $start->diffInDays(...$args);

        return $start->diffInDays(...);
    }
}
