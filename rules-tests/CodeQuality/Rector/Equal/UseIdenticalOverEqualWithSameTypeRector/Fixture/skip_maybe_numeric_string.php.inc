<?php

namespace Rector\Tests\CodeQuality\Rector\Equal\UseIdenticalOverEqualWithSameTypeRector\Fixture;

/**
 * Both sides can be numeric strings, which == compares as numbers: '1e3' == '1000' is true
 */
final class SkipMaybeNumericString
{
    public function run(string $firstValue, string $secondValue)
    {
        $isSame = $firstValue == $secondValue;
        $isDifferent = $firstValue != $secondValue;
    }

    public function compareToNumericString(string $value)
    {
        return $value == '100';
    }
}
