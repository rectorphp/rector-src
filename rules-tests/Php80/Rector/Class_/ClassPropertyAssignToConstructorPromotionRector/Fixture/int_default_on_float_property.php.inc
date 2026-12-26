<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class IntDefaultOnFloatProperty
{
    private float $price;

    public function __construct($price = 0)
    {
        $this->price = $price;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class IntDefaultOnFloatProperty
{
    public function __construct(
        private float $price = 0,
    ) {
    }
}

?>
