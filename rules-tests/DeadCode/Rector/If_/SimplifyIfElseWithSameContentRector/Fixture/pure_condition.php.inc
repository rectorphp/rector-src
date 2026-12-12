<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class PureCondition
{
    public function run(string $name, int $count)
    {
        if (strlen($name) > 5 && $count === 1) {
            return 'ok';
        } else {
            return 'ok';
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class PureCondition
{
    public function run(string $name, int $count)
    {
        return 'ok';
    }
}

?>
