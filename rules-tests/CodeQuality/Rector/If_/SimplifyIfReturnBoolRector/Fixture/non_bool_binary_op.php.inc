<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class NonBoolBinaryOp
{
    private const int FLAG = 4;

    public function bitwise(int $flags): bool
    {
        if ($flags & self::FLAG) {
            return true;
        }

        return false;
    }

    public function negatedBitwise(int $flags): bool
    {
        if (! ($flags & self::FLAG)) {
            return false;
        }

        return true;
    }

    public function modulo(int $number): bool
    {
        if ($number % 2) {
            return true;
        }

        return false;
    }

    public function coalesce(array $options)
    {
        if ($options['enabled'] ?? false) {
            return true;
        }

        return false;
    }

    public function comparison($a, $b)
    {
        if ($a > $b) {
            return true;
        }

        return false;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class NonBoolBinaryOp
{
    private const int FLAG = 4;

    public function bitwise(int $flags): bool
    {
        return (bool) ($flags & self::FLAG);
    }

    public function negatedBitwise(int $flags): bool
    {
        return (bool) ($flags & self::FLAG);
    }

    public function modulo(int $number): bool
    {
        return (bool) ($number % 2);
    }

    public function coalesce(array $options)
    {
        return (bool) ($options['enabled'] ?? false);
    }

    public function comparison($a, $b)
    {
        return $a > $b;
    }
}

?>
