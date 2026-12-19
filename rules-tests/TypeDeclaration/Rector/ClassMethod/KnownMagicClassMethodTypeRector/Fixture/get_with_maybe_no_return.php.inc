<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector\Fixture;

final class GetWithMaybeNoReturn
{
    private array $values = [];

    public function __get($name)
    {
        if (isset($this->values[$name])) {
            return $this->values[$name];
        }

        trigger_error('Undefined property ' . $name, E_USER_WARNING);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector\Fixture;

final class GetWithMaybeNoReturn
{
    private array $values = [];

    public function __get(string $name)
    {
        if (isset($this->values[$name])) {
            return $this->values[$name];
        }

        trigger_error('Undefined property ' . $name, E_USER_WARNING);
    }
}

?>
