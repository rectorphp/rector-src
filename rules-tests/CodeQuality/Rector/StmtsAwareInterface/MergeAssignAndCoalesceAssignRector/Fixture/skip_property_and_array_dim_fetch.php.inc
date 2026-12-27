<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipPropertyAndArrayDimFetch
{
    public function run($cursor)
    {
        $value = $cursor->magic;
        $value ??= 'default';

        $item = $cursor['key'];
        $item ??= 'default';

        return [$value, $item];
    }
}
