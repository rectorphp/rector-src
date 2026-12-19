<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector\Fixture;

final class GetWithBareReturn
{
    private array $values = [];

    public function __get($name)
    {
        if (! isset($this->values[$name])) {
            return;
        }

        return $this->values[$name];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector\Fixture;

final class GetWithBareReturn
{
    private array $values = [];

    public function __get(string $name)
    {
        if (! isset($this->values[$name])) {
            return;
        }

        return $this->values[$name];
    }
}

?>
