<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class TernaryCondition
{
    public function cast($a, $b, $c)
    {
        if ($a ? $b : $c) {
            return true;
        }

        return false;
    }

    public function negate($a, $b)
    {
        if ($a ?: $b) {
            return false;
        }

        return true;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class TernaryCondition
{
    public function cast($a, $b, $c)
    {
        return (bool) ($a ? $b : $c);
    }

    public function negate($a, $b)
    {
        return !($a ?: $b);
    }
}

?>
