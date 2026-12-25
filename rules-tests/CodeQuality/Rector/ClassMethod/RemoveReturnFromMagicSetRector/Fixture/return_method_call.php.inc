<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class ReturnMethodCall
{
    /**
     * @return $this
     */
    public function __set(string $name, mixed $value)
    {
        return $this->addUpdatedField(strtolower($name), $value);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class ReturnMethodCall
{
    public function __set(string $name, mixed $value)
    {
        $this->addUpdatedField(strtolower($name), $value);
    }
}

?>
