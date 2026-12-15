<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class ComplexConditionReturnTrue
{
    public function run($value, $secondValue)
    {
        if (($value === true) || ($secondValue === true)) {
            return true;
        }

        return false;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class ComplexConditionReturnTrue
{
    public function run($value, $secondValue)
    {
        return ($value === true) || ($secondValue === true);
    }
}

?>
