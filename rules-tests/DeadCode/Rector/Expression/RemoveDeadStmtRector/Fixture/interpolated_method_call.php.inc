<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class InterpolatedMethodCall
{
    public function run()
    {
        "{$this->name()}";
    }

    private function name(): string
    {
        return 'name';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class InterpolatedMethodCall
{
    public function run()
    {
        $this->name();
    }

    private function name(): string
    {
        return 'name';
    }
}

?>
