<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class MoveBareVarToParam
{
    /**
     * @var string
     */
    private $name;

    /**
     * @var string[]
     */
    private $displayProperties;

    public function __construct(string $name, array $displayProperties)
    {
        $this->name = $name;
        $this->displayProperties = $displayProperties;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class MoveBareVarToParam
{
    /**
     * @param string[] $displayProperties
     */
    public function __construct(
        private string $name,
        private array $displayProperties,
    )
    {
    }
}

?>
