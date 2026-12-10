<?php

namespace Rector\Tests\CodeQuality\Rector\Empty_\SimplifyEmptyCheckOnEmptyArrayRector\Fixture;

final class NonTypedPropertyHasDefaultValueNeverAssigned
{
    /** @var array */
    private $property = [];

    public function isEmpty(): bool
    {
        return empty($this->property);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Empty_\SimplifyEmptyCheckOnEmptyArrayRector\Fixture;

final class NonTypedPropertyHasDefaultValueNeverAssigned
{
    /** @var array */
    private $property = [];

    public function isEmpty(): bool
    {
        return $this->property === [];
    }
}

?>
