<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignPowAndMinus
{
    private $power = 2;

    private $diff = 10;

    private $product = 1;

    public function run(int $exponent, int $factor)
    {
        $this->power **= $exponent;
        $this->diff -= 1.5;
        $this->product *= $factor;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignPowAndMinus
{
    private int|float $power = 2;

    private int|float $diff = 10;

    private int $product = 1;

    public function run(int $exponent, int $factor)
    {
        $this->power **= $exponent;
        $this->diff -= 1.5;
        $this->product *= $factor;
    }
}

?>
