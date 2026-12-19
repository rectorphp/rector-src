<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class ReturnInClosureBeforeAssign
{
    private string $name;

    public function __construct(string $name)
    {
        $callback = function () {
            return 1;
        };

        $this->name = $name;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class ReturnInClosureBeforeAssign
{
    public function __construct(private string $name)
    {
        $callback = function () {
            return 1;
        };
    }
}

?>
