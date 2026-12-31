<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class SkipDifferentValueTypes
{
    private const string NAME = 'name';

    public function stringAndBool($value): bool
    {
        return $value !== '0' && $value !== '1' && $value !== false;
    }

    public function stringAndNull($value): bool
    {
        return $value !== '0' && $value !== '1' && $value !== null;
    }

    public function intAndFloat($value): bool
    {
        return $value !== 1 && $value !== 2 && $value !== 3.5;
    }

    public function constantAndBool($value): bool
    {
        return $value !== self::NAME && $value !== 'other' && $value !== false;
    }
}
