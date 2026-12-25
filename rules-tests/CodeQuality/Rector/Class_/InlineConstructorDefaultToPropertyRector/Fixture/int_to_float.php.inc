<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

final class IntToFloat
{
    private float $total;

    private ?int $count;

    public function __construct()
    {
        $this->total = 0;
        $this->count = null;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

final class IntToFloat
{
    private float $total = 0;

    private ?int $count = null;

    public function __construct()
    {
    }
}

?>
