<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SomeClassConst
{
    /**
     * Max retry count.
     */
    public const MAX_RETRY_COUNT = 3;
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SomeClassConst
{
    public const MAX_RETRY_COUNT = 3;
}

?>
