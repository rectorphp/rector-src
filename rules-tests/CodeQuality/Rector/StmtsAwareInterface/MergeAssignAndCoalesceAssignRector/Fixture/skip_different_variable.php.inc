<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipDifferentVariable
{
    public function run($cursor)
    {
        $value = $cursor->peek();
        $other ??= 'default';

        return [$value, $other];
    }
}
