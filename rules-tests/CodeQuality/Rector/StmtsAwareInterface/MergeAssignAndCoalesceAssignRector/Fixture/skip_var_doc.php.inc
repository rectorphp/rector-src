<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipVarDoc
{
    public function run($cursor)
    {
        /** @var string|null $value */
        $value = $cursor->peek();
        $value ??= 'default';

        return $value;
    }
}
