<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class RemovePromotedAndUntypedPropertyRead
{
    private $untyped;

    public function __construct(
        private string $name
    ) {
    }

    public function run()
    {
        $this->untyped;
        $this->name;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class RemovePromotedAndUntypedPropertyRead
{
    private $untyped;

    public function __construct(
        private string $name
    ) {
    }

    public function run()
    {
    }
}

?>
