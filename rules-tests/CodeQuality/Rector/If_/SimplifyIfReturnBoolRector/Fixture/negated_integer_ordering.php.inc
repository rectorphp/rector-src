<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class NegatedIntegerOrdering
{
    public function smaller(int $first, int $second): bool
    {
        if ($first < $second) {
            return false;
        }

        return true;
    }

    public function smallerOrEqual(int $first, int $second): bool
    {
        if ($first <= $second) {
            return false;
        }

        return true;
    }

    public function greater(int $first, int $second): bool
    {
        if ($first > $second) {
            return false;
        }

        return true;
    }

    public function greaterOrEqual(int $first, int $second): bool
    {
        if ($first >= $second) {
            return false;
        }

        return true;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class NegatedIntegerOrdering
{
    public function smaller(int $first, int $second): bool
    {
        return $first >= $second;
    }

    public function smallerOrEqual(int $first, int $second): bool
    {
        return $first > $second;
    }

    public function greater(int $first, int $second): bool
    {
        return $first <= $second;
    }

    public function greaterOrEqual(int $first, int $second): bool
    {
        return $first < $second;
    }
}

?>
