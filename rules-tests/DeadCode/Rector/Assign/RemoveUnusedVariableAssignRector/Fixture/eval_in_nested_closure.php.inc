<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class EvalInNestedClosure
{
    public function run(int $modulo): \Closure
    {
        $unused = $modulo;

        return function (string $code) {
            return eval($code);
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class EvalInNestedClosure
{
    public function run(int $modulo): \Closure
    {
        return function (string $code) {
            return eval($code);
        };
    }
}

?>
