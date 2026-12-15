<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SkipMoreDescriptive
{
    /**
     * Get the user for the given ID.
     */
    public function getUser(int $id): ?object
    {
        return null;
    }
}

?>
