<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

final class ReturnStaticOnReturnStatic
{
    /**
     * @return static
     */
    public static function create(): static
    {
        return new static();
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

final class ReturnStaticOnReturnStatic
{
    public static function create(): static
    {
        return new static();
    }
}

?>
