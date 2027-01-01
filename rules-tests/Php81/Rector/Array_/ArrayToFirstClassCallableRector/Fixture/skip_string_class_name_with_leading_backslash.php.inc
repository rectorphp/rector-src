<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipStringClassNameWithLeadingBackslash
{
    public function run(array $values): array
    {
        uasort($values, ['\Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\SkipStringClassNameWithLeadingBackslash', 'sortByWeight']);

        return $values;
    }

    public static function sortByWeight(array $first, array $second): int
    {
        return $first['weight'] <=> $second['weight'];
    }
}
