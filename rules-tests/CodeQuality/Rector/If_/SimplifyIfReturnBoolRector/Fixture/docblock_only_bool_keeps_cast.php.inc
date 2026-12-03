<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class DocblockOnlyBoolKeepsCast
{
    /**
     * @param bool $value
     */
    public function run($value)
    {
        if ($value) {
            return true;
        }

        return false;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

final class DocblockOnlyBoolKeepsCast
{
    /**
     * @param bool $value
     */
    public function run($value)
    {
        return (bool) $value;
    }
}

?>
