<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipCommentOnCoalesceAssign
{
    public function run($cursor)
    {
        $value = $cursor->peek();
        // end of line
        $value ??= 'default';

        return $value;
    }
}
