<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayMergeOfNonArraysToSimpleArrayRector\Fixture;

final class SkipUnpackedArg
{
    public function run(array $first, array $second)
    {
        return array_merge([], ...[$first, $second]);
    }
}
