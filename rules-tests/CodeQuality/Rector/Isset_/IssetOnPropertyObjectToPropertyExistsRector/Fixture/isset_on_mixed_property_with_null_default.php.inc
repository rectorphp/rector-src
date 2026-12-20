<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class IssetOnMixedPropertyWithNullDefault
{
    private mixed $transformer = null;

    public function run()
    {
        return isset($this->transformer);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class IssetOnMixedPropertyWithNullDefault
{
    private mixed $transformer = null;

    public function run()
    {
        return $this->transformer !== null;
    }
}

?>
