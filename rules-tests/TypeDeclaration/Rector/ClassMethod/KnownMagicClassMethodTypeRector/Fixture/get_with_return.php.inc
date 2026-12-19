<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector\Fixture;

final class GetWithReturn
{
    private array $values = [];

    public function __get($name)
    {
        if (! isset($this->values[$name])) {
            throw new \OutOfBoundsException($name);
        }

        return $this->values[$name];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector\Fixture;

final class GetWithReturn
{
    private array $values = [];

    public function __get(string $name): mixed
    {
        if (! isset($this->values[$name])) {
            throw new \OutOfBoundsException($name);
        }

        return $this->values[$name];
    }
}

?>
