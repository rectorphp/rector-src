<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class NonBoolBinaryOp
{
    private const int FLAG = 4;

    public function run(int $flags, array $options, $a, $b)
    {
        $bitwise = $flags & self::FLAG ? true : false;
        $modulo = $flags % 2 ? true : false;
        $coalesce = ($options['enabled'] ?? null) ? true : false;
        $comparison = $a > $b ? true : false;

        return [$bitwise, $modulo, $coalesce, $comparison];
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class NonBoolBinaryOp
{
    private const int FLAG = 4;

    public function run(int $flags, array $options, $a, $b)
    {
        $bitwise = (bool) ($flags & self::FLAG);
        $modulo = (bool) ($flags % 2);
        $coalesce = (bool) ($options['enabled'] ?? null);
        $comparison = $a > $b;

        return [$bitwise, $modulo, $coalesce, $comparison];
    }
}

?>
