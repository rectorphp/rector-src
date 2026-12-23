<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class NonPrivateProperty
{
    public ?array $decoded = null;

    protected $items;

    public function run()
    {
        // no processed file unsets them
        isset($this->decoded);
        isset($this->items);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class NonPrivateProperty
{
    public ?array $decoded = null;

    protected $items;

    public function run()
    {
        // no processed file unsets them
        $this->decoded !== null;
        $this->items !== null;
    }
}

?>
