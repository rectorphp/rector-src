<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class RemoveAssignedClosure
{
    private $value;

    public function run($item, $exception)
    {
        $this->value = function () { yield 1; };
        $this->value = fn () => include 'config.php';
        $this->value = function () { some_call(); };
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class RemoveAssignedClosure
{
    public function run($item, $exception)
    {
    }
}

?>
