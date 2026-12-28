<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class SkipByRefValue
{
    private const string MARKER = '__visited__';

    public static function isRecursive(array &$items): bool
    {
        if (isset($items[self::MARKER])) {
            return true;
        }

        $items[self::MARKER] = true;

        foreach ($items as $key => &$item) {
            if ($key !== self::MARKER && is_array($item) && self::isRecursive($item)) {
                return true;
            }
        }

        return false;
    }
}
