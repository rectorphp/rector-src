<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipFirstClassCallable
{
    public function run($cursor)
    {
        $value = $cursor->peek(...);
        $value ??= 'default';

        return $value;
    }
}
