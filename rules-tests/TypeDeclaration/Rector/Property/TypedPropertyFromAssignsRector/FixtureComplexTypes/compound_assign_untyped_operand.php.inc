<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignUntypedOperand
{
    private $total = 0;

    public function add($value)
    {
        $this->total += $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignUntypedOperand
{
    private int|float $total = 0;

    public function add($value)
    {
        $this->total += $value;
    }
}

?>
