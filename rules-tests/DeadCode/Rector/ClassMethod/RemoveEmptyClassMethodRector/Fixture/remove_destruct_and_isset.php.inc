<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

final class RemoveDestructAndIsset
{
    public $name;

    public function __isset($name)
    {
    }

    public function __destruct()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

final class RemoveDestructAndIsset
{
    public $name;
}

?>
