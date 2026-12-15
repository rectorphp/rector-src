<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class Acronym
{
    /**
     * Get the HTTP client.
     */
    public function getHTTPClient(): ?object
    {
        return null;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class Acronym
{
    public function getHTTPClient(): ?object
    {
        return null;
    }
}

?>
