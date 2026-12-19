<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class DocblockWithCommentAfterParams extends \Exception
{
    /**
     * The value.
     */
    private string $value;

    public function __construct(
        $message,
        string $value // some note
    ) {
        parent::__construct($message);
        $this->value = $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class DocblockWithCommentAfterParams extends \Exception
{
    public function __construct(
        $message,
        /**
         * The value.
         */
        private string $value // some note
    ) {
        parent::__construct($message);
    }
}

?>
