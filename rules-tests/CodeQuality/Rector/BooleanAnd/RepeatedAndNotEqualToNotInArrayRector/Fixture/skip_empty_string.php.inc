<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class SkipEmptyString
{
    public function onlyStrings($value): bool
    {
        return $value !== 'a' && $value !== '' && $value !== 'b';
    }

    public function stringsAndBool($value): bool
    {
        return $value !== '0' && $value !== '' && $value !== false;
    }
}
