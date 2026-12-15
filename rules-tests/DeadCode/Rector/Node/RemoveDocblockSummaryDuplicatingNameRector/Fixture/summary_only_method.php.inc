<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SummaryOnlyMethod
{
    /**
     * Get the user.
     */
    public function getUser(): ?object
    {
        return null;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SummaryOnlyMethod
{
    public function getUser(): ?object
    {
        return null;
    }
}

?>
