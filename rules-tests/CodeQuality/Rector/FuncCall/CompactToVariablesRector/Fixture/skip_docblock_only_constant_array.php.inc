<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\CompactToVariablesRector\Fixture;

final class SkipDocblockOnlyConstantArray
{
    /**
     * @param array{'one', 'two'} $names
     */
    public function run($names)
    {
        $one = 1;
        $two = 2;

        return compact($names);
    }
}
