<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class NestedReturn
{
    public function __set(string $name, mixed $value)
    {
        if ($name === 'first') {
            // set first
            return $this->setFirst($value);
        }

        if ($name === 'second') {
            return false;
        }

        $this->data[$name] = $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class NestedReturn
{
    public function __set(string $name, mixed $value)
    {
        if ($name === 'first') {
            // set first
            $this->setFirst($value);
            return;
        }

        if ($name === 'second') {
            return;
        }

        $this->data[$name] = $value;
    }
}

?>
