<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

final class PropertyArrayDimFetch
{
    /**
     * @var array<string, string>
     */
    private array $items = [];

    public function run(): string
    {
        return $this->items['a'] ? $this->items['a'] : 'default';
    }
}

?>
-----
<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

final class PropertyArrayDimFetch
{
    /**
     * @var array<string, string>
     */
    private array $items = [];

    public function run(): string
    {
        return $this->items['a'] ?: 'default';
    }
}

?>
