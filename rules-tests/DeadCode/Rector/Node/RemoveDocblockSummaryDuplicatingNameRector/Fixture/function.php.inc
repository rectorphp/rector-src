<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

/**
 * Format the user name.
 */
function formatUserName(string $name): string
{
    return trim($name);
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

function formatUserName(string $name): string
{
    return trim($name);
}

?>
