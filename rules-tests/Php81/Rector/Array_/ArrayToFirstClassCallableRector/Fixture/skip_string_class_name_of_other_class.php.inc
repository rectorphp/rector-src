<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipStringClassNameOfOtherClass
{
    public function run(array $values): array
    {
        usort($values, ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\OtherClassWithSort', 'sortPrivately']);
        usort($values, ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\OtherClassWithSort', 'sortNonStatic']);

        return $values;
    }
}

final class OtherClassWithSort
{
    private static function sortPrivately(array $first, array $second): int
    {
        return $first <=> $second;
    }

    public function sortNonStatic(array $first, array $second): int
    {
        return $first <=> $second;
    }
}
