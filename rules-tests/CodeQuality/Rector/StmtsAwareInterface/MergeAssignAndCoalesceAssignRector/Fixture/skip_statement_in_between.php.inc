<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class SkipStatementInBetween
{
    public function run($cursor)
    {
        $value = $cursor->peek();
        $cursor->advance();
        $value ??= 'default';

        return $value;
    }
}
