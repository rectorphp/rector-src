<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignOnOtherClassKeepsInt
{
    private $total = 0;

    public function add(\stdClass $other)
    {
        $other->total += 1.5;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignOnOtherClassKeepsInt
{
    private int $total = 0;

    public function add(\stdClass $other)
    {
        $other->total += 1.5;
    }
}

?>
