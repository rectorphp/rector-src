<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class UnsetPropertyItem
{
    private ?array $items = null;

    public function reset(): void
    {
        unset($this->items['key']);
    }

    public function run(): bool
    {
        return isset($this->items);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class UnsetPropertyItem
{
    private ?array $items = null;

    public function reset(): void
    {
        unset($this->items['key']);
    }

    public function run(): bool
    {
        return $this->items !== null;
    }
}

?>
