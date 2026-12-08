<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source\AbstractSearchService;

final class SkipNarrowerParentReturnTag extends AbstractSearchService
{
    /**
     * @return array
     */
    protected function loadSearchParameters(): array
    {
        return [];
    }

    protected function loadItems(): array
    {
        return [];
    }
}
