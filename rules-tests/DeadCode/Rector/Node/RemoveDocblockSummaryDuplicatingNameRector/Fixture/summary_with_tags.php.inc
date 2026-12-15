<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SummaryWithTags
{
    /**
     * Find the user.
     *
     * @param positive-int $id
     * @return object|null
     */
    public function findUser(int $id)
    {
        return null;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SummaryWithTags
{
    /**
     * @param positive-int $id
     * @return object|null
     */
    public function findUser(int $id)
    {
        return null;
    }
}

?>
