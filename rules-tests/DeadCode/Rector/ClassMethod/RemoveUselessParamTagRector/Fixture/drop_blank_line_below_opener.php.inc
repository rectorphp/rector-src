<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector\Fixture;

final class DropBlankLineBelowOpener
{
    /**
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

final class DropBlankLineBelowOpener
{
    /**
     * @return bool
     */
    private function isPrivate(string $ip)
    {
        return $ip === '';
    }
}

?>
