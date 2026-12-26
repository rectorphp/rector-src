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

    public function compareWithNull(?\DateTime $a, ?\DateTime $b, bool $c)
    {
        if ($c ? $a : $b) {
            return true;
        }

        return false;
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

    public function compareWithNull(?\DateTime $a, ?\DateTime $b, bool $c)
    {
        return ($c ? $a : $b) !== null;
    }
}

?>
