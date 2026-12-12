<?php

namespace Rector\Tests\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector\Fixture;

final class KeepCallbackCondition
{
    public function run(array $items)
    {
        if (array_filter($items, fn ($item) => $item->save()) !== []) {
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

final class KeepCallbackCondition
{
    public function run(array $items)
    {
        array_filter($items, fn ($item) => $item->save()) !== [];
        return 'ok';
    }
}

?>
