<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveUnreachableStatementRector\Fixture;

final class YieldInNestedClosure
{
    public function run(): array
    {
        return [];

        $items = function () {
            yield 1;
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveUnreachableStatementRector\Fixture;

final class YieldInNestedClosure
{
    public function run(): array
    {
        return [];
    }
}

?>
