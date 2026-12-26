<?php

namespace Rector\Tests\Php85\Rector\Class_\SleepToSerializeRector\Fixture;

final class SleepWithArrayReturnType
{
    private $id;

    private $name;

    public function __sleep(): array
    {
        return ['id', 'name'];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php85\Rector\Class_\SleepToSerializeRector\Fixture;

final class SleepWithArrayReturnType
{
    private $id;

    private $name;

    public function __serialize(): array
    {
        return ['id' => $this->id, 'name' => $this->name];
    }
}

?>
