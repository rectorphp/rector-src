<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector\Fixture;

final class KeepDoubledBlankLineNotCreated
{
    /**
     * Summary
     *
     *
     * More
     *
     * @param string $ip
     * @return bool
     */
    private function isPrivate(string $ip)
    {
        return $ip === '';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector\Fixture;

final class KeepDoubledBlankLineNotCreated
{
    /**
     * Summary
     *
     *
     * More
     *
     * @return bool
     */
    private function isPrivate(string $ip)
    {
        return $ip === '';
    }
}

?>
