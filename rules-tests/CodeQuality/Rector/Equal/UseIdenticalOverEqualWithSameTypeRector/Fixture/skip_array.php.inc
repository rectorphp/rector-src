<?php

namespace Rector\Tests\CodeQuality\Rector\Equal\UseIdenticalOverEqualWithSameTypeRector\Fixture;

/**
 * Array items are compared loosely by ==, e.g. ['1e3'] == ['1000'] is true
 */
final class SkipArray
{
    public function run(string $firstValue, string $secondValue)
    {
        $isSame = [$firstValue] == [$secondValue];
        $isDifferent = [$firstValue] != [$secondValue];
    }
}
