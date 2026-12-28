<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\StrlenZeroToIdenticalEmptyStringRector\Fixture;

class AssignedValue
{
    public function run($item)
    {
        if (0 === strlen($value = $item->getValue())) {
            return null;
        }

        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\StrlenZeroToIdenticalEmptyStringRector\Fixture;

class AssignedValue
{
    public function run($item)
    {
        if ((string) ($value = $item->getValue()) === '') {
            return null;
        }

        return $value;
    }
}

?>
