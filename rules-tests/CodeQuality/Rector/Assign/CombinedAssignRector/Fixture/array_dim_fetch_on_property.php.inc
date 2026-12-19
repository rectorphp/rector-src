<?php

namespace Rector\Tests\CodeQuality\Rector\Assign\CombinedAssignRector\Fixture;

final class ArrayDimFetchOnProperty
{
    private array $items = [];

    private static array $counts = [];

    public function run(string $key, int $i)
    {
        $this->items[$key][$i] = $this->items[$key][$i] + 10;
        self::$counts[$key] = self::$counts[$key] + 1;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Assign\CombinedAssignRector\Fixture;

final class ArrayDimFetchOnProperty
{
    private array $items = [];

    private static array $counts = [];

    public function run(string $key, int $i)
    {
        $this->items[$key][$i] += 10;
        self::$counts[$key] += 1;
    }
}

?>
