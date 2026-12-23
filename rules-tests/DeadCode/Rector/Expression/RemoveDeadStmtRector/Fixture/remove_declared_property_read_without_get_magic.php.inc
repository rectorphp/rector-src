<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class RemoveDeclaredPropertyReadWithoutGetMagic
{
    public array $groups = [];

    public function run()
    {
        $this->groups;

        return $this->groups;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class RemoveDeclaredPropertyReadWithoutGetMagic
{
    public array $groups = [];

    public function run()
    {
        return $this->groups;
    }
}

?>
