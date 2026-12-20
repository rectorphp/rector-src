<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class NullableObjectCheckedBefore
{
    private $name;

    public function hasName(?NullableObjectCheckedBefore $object): bool
    {
        if ($object === null) {
            return false;
        }

        return isset($object->name);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class NullableObjectCheckedBefore
{
    private $name;

    public function hasName(?NullableObjectCheckedBefore $object): bool
    {
        if ($object === null) {
            return false;
        }

        return $object->name !== null;
    }
}

?>
