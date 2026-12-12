<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignToFloat
{
    private $total = 0;

    private $ratio = 10;

    private $count = 0;

    private $name = '';

    public function add(float $price, int $count, string $name)
    {
        $this->total += $price;
        $this->ratio /= 4;
        $this->count += $count;
        $this->name .= $name;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignToFloat
{
    private int|float $total = 0;

    private int|float $ratio = 10;

    private int $count = 0;

    private string $name = '';

    public function add(float $price, int $count, string $name)
    {
        $this->total += $price;
        $this->ratio /= 4;
        $this->count += $count;
        $this->name .= $name;
    }
}

?>
