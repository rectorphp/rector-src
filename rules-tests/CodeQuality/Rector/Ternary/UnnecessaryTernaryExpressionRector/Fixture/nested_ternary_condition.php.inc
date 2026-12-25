<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class NestedTernaryCondition
{
    public function cast($a, $b, $c)
    {
        return ($a ? $b : $c) ? true : false;
    }

    public function negate($a, $b, $c)
    {
        return ($a ? $b : $c) ? false : true;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class NestedTernaryCondition
{
    public function cast($a, $b, $c)
    {
        return (bool) ($a ? $b : $c);
    }

    public function negate($a, $b, $c)
    {
        return !($a ? $b : $c);
    }
}

?>
