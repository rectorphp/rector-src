<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipVariableInDefault
{
    public function run($cursor)
    {
        $value = $cursor->peek();
        $value ??= $cursor->fallback($value);

        return $value;
    }
}
