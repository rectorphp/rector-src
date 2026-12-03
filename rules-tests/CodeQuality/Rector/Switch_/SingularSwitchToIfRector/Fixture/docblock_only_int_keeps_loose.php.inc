<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class DocblockOnlyIntKeepsLoose
{
    /**
     * @param int $value
     */
    public function run($value)
    {
        switch ($value) {
            case 100:
                return 'hit';
        }

        return 'miss';
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Switch_\SingularSwitchToIfRector\Fixture;

final class DocblockOnlyIntKeepsLoose
{
    /**
     * @param int $value
     */
    public function run($value)
    {
        if ($value == 100) {
            return 'hit';
        }

        return 'miss';
    }
}

?>
