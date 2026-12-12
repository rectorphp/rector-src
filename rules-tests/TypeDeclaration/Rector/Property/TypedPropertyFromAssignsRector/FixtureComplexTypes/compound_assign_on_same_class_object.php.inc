<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignOnSameClassObject
{
    private $total = 0;

    public function add(self $other)
    {
        $other->total += 1.5;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignOnSameClassObject
{
    private int|float $total = 0;

    public function add(self $other)
    {
        $other->total += 1.5;
    }
}

?>
