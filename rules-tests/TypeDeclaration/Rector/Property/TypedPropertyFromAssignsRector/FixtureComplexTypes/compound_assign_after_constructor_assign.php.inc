<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignAfterConstructorAssign
{
    private $total;

    public function __construct()
    {
        $this->total = 0;
    }

    public function add(float $price)
    {
        $this->total += $price;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignAfterConstructorAssign
{
    private int|float $total;

    public function __construct()
    {
        $this->total = 0;
    }

    public function add(float $price)
    {
        $this->total += $price;
    }
}

?>
