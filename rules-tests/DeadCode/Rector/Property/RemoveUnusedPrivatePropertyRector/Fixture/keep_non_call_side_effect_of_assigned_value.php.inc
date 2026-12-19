<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class KeepNonCallSideEffectOfAssignedValue
{
    private $value;

    public function run($item, $exception)
    {
        $this->value = $item++;
        $this->value = [$item = 5];
        $this->value = $item ?? throw $exception;
        $this->value = $item ?? exit(1);
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class KeepNonCallSideEffectOfAssignedValue
{
    public function run($item, $exception)
    {
        $item++;
        [$item = 5];
        $item ?? throw $exception;
        $item ?? exit(1);
    }
}

?>
