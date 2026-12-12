<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class ParamReadAfterAssign
{
    private int $count;

    private array $names = [];

    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;

        $this->count = count($items);
        $this->names[$items[0]] = $items[1];
        $callback = function (array $items): void {
            sort($items);
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class ParamReadAfterAssign
{
    private int $count;

    private array $names = [];

    public function __construct(private array $items)
    {
        $this->count = count($this->items);
        $this->names[$this->items[0]] = $this->items[1];
        $callback = function (array $items): void {
            sort($items);
        };
    }
}

?>
