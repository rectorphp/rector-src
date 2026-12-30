<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\FixturePhp85;

final class VoidCastDynamicCallWithoutNoDiscard
{
    public function __invoke(): int
    {
        return 1;
    }

    public function run(self $service, $unknown): void
    {
        (void) $service();
        (void) $unknown();
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\FixturePhp85;

final class VoidCastDynamicCallWithoutNoDiscard
{
    public function __invoke(): int
    {
        return 1;
    }

    public function run(self $service, $unknown): void
    {
        $service();
        $unknown();
    }
}

?>
