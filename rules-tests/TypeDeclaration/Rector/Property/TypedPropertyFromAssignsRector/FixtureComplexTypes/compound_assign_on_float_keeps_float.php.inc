<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignOnFloatKeepsFloat
{
    private $total = 0.0;

    public function add(int $amount)
    {
        $this->total += $amount;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignOnFloatKeepsFloat
{
    private float $total = 0.0;

    public function add(int $amount)
    {
        $this->total += $amount;
    }
}

?>
