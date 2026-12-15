<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SomeProperty
{
    /** The user name. */
    private string $userName = '';

    /**
     * The tags.
     *
     * @var list<string>
     */
    private array $tags = [];
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\Fixture;

final class SomeProperty
{
    private string $userName = '';

    /**
     * @var list<string>
     */
    private array $tags = [];
}

?>
