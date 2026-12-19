<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class WithOnOtherObject
{
    public function test($query)
    {
        $query->latest()->with([$this, 'run']);
    }

    public function run()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class WithOnOtherObject
{
    public function test($query)
    {
        $query->latest()->with($this->run(...));
    }

    public function run()
    {
    }
}

?>
