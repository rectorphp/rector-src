<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipArrayCallableStringClassNameWithLeadingBackslash
{
    public function run(array $values): array
    {
        uasort($values, ['\Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture\SkipArrayCallableStringClassNameWithLeadingBackslash', 'sortByWeight']);

        return $values;
    }

    private static function sortByWeight(array $first, array $second): int
    {
        return $first['weight'] <=> $second['weight'];
    }
}
