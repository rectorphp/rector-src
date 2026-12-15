<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SkipMultilineSummary
{
    /**
     * Get the user
     * name.
     */
    public function getUserName(): string
    {
        return '';
    }
}

?>
