<?php

namespace Rector\Tests\Php74\Rector\If_\IfToNullCoalescingAssignRector\Fixture;

final class NativeArray
{
    private array $items = [];

    private ?array $nullableItems = null;

    public function run(array $values, string $key)
    {
        if (! isset($this->items[$key])) {
            $this->items[$key] = 1;
        }

        if (! isset($this->nullableItems[$key])) {
            $this->nullableItems[$key] = 1;
        }

        if ($values[$key] === null) {
            $values[$key] = 1;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php74\Rector\If_\IfToNullCoalescingAssignRector\Fixture;

final class NativeArray
{
    private array $items = [];

    private ?array $nullableItems = null;

    public function run(array $values, string $key)
    {
        $this->items[$key] ??= 1;

        $this->nullableItems[$key] ??= 1;

        $values[$key] ??= 1;
    }
}

?>
