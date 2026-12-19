<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class KeepEvalPrintShellExecOfAssignedValue
{
    private $value;

    public function run($item, $exception)
    {
        $this->value = eval('return 1;');
        $this->value = print 'text';
        $this->value = `ls`;
        $this->value = yield from $item;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class KeepEvalPrintShellExecOfAssignedValue
{
    public function run($item, $exception)
    {
        eval('return 1;');
        print 'text';
        `ls`;
        yield from $item;
    }
}

?>
