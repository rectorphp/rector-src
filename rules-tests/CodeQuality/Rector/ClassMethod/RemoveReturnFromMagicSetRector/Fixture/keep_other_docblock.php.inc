<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class KeepOtherDocblock
{
    /**
     * Store the field
     *
     * @param mixed $value
     * @return $this
     */
    public function __set(string $name, mixed $value)
    {
        $this->data[$name] = $value;

        return $this;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class KeepOtherDocblock
{
    /**
     * Store the field
     *
     * @param mixed $value
     */
    public function __set(string $name, mixed $value)
    {
        $this->data[$name] = $value;
    }
}

?>
