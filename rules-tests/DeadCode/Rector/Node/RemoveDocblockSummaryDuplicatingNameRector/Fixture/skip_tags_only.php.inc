<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SkipTagsOnly
{
    /**
     * @return list<string>
     */
    public function getUser(): array
    {
        return [];
    }
}

?>
