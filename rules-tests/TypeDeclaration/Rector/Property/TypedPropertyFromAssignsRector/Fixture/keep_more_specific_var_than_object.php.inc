<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Source\SomeFieldType;

final class KeepMoreSpecificVarThanObject
{
    /**
     * @var SomeFieldType
     */
    private $fieldType;

    public function getFieldType(string $type): ?SomeFieldType
    {
        if ($this->fieldType !== null) {
            return $this->fieldType;
        }

        $this->fieldType = new $type();
        return $this->fieldType;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Source\SomeFieldType;

final class KeepMoreSpecificVarThanObject
{
    /**
     * @var SomeFieldType
     */
    private ?object $fieldType = null;

    public function getFieldType(string $type): ?SomeFieldType
    {
        if ($this->fieldType !== null) {
            return $this->fieldType;
        }

        $this->fieldType = new $type();
        return $this->fieldType;
    }
}

?>
