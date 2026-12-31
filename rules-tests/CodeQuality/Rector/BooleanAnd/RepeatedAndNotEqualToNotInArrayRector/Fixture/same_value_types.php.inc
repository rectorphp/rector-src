<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class SameValueTypes
{
    private const int LIMIT = 100;

    public function ints($value): bool
    {
        return $value !== 1 && $value !== 2 && $value !== self::LIMIT;
    }

    public function floats($value): bool
    {
        return $value !== 1.5 && $value !== 2.5 && $value !== 3.5;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanAnd\RepeatedAndNotEqualToNotInArrayRector\Fixture;

final class SameValueTypes
{
    private const int LIMIT = 100;

    public function ints($value): bool
    {
        return !in_array($value, [1, 2, self::LIMIT], true);
    }

    public function floats($value): bool
    {
        return !in_array($value, [1.5, 2.5, 3.5], true);
    }
}

?>
