<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class DynamicPropertyRead
{
    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function get(string $name): array
    {
        return $this->$name;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class DynamicPropertyRead
{
    private readonly array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function get(string $name): array
    {
        return $this->$name;
    }
}

?>
