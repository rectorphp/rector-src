<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class ReturnAssign
{
    public function __set(string $name, mixed $value)
    {
        return $this->data[$name] = $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class ReturnAssign
{
    public function __set(string $name, mixed $value)
    {
        $this->data[$name] = $value;
    }
}

?>
