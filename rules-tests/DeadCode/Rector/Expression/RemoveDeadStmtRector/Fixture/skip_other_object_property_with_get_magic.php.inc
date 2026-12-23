<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

use Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Source\LazyGroups;

final class SkipOtherObjectPropertyWithGetMagic
{
    public function run(LazyGroups $lazyGroups)
    {
        $lazyGroups->groups;

        return (array) $lazyGroups;
    }
}
