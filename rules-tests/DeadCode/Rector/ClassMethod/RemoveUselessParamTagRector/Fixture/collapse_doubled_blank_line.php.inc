<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector\Fixture;

final class CollapseDoubledBlankLine
{
    /**
     * Whether it is private.
     *
     * @param string $ip
     *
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

final class CollapseDoubledBlankLine
{
    /**
     * Whether it is private.
     *
     * @return bool
     */
    private function isPrivate(string $ip)
    {
        return $ip === '';
    }
}

?>
