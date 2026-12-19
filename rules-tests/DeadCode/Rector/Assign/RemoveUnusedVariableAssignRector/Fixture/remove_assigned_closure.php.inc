<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

function removeAssignedClosure()
{
    $generator = function () { yield 1; };
    $caller = function () { some_call(); };
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

function removeAssignedClosure()
{
}

?>
