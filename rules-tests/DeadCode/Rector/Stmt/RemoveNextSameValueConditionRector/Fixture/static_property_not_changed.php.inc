<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class StaticPropertyNotChanged
{
    private static bool $isDebug = false;

    public function run(): void
    {
        if (self::$isDebug) {
            echo 'start';
        }

        if (self::$isDebug) {
            echo 'time: ' . $_SERVER['REQUEST_TIME'];
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class StaticPropertyNotChanged
{
    private static bool $isDebug = false;

    public function run(): void
    {
        if (self::$isDebug) {
            echo 'start';
            echo 'time: ' . $_SERVER['REQUEST_TIME'];
        }
    }
}

?>
