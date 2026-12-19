<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class DocblockWithKeptParam extends \Exception
{
    /**
     * The value.
     */
    private string $value;

    public function __construct($message, string $value)
    {
        parent::__construct($message);

        $this->value = $value;

        // keep the blank lines of the body

        $this->code = 100;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class DocblockWithKeptParam extends \Exception
{
    public function __construct(
        $message,
        /**
         * The value.
         */
        private string $value,
    ) {
        parent::__construct($message);

        // keep the blank lines of the body

        $this->code = 100;
    }
}

?>
