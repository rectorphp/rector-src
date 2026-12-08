<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source\AbstractSearchService;

final class SameParentReturnTag extends AbstractSearchService
{
    protected function loadSearchParameters(): array
    {
        return [];
    }

    /**
     * @return array
     */
    protected function loadItems(): array
    {
        return [];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source\AbstractSearchService;

final class SameParentReturnTag extends AbstractSearchService
{
    protected function loadSearchParameters(): array
    {
        return [];
    }

    protected function loadItems(): array
    {
        return [];
    }
}

?>
