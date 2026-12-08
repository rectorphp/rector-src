<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source;

abstract class AbstractSearchService
{
    /**
     * @return array<string, \stdClass>
     */
    abstract protected function loadSearchParameters(): array;

    /**
     * @return array
     */
    abstract protected function loadItems(): array;
}
