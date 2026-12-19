<?php

namespace Rector\Tests\CodeQuality\Rector\Assign\CombinedAssignRector\Fixture;

final class SkipLanguageConstructInVariable
{
    public function run(array $items)
    {
        $items[yield] = $items[yield] + 10;
        $items[yield from [1]] = $items[yield from [1]] + 10;
        $items[include 'key.php'] = $items[include 'key.php'] + 10;
        $items[eval('return 1;')] = $items[eval('return 1;')] + 10;
        $items[print 'key'] = $items[print 'key'] + 10;
        $items[`date`] = $items[`date`] + 10;

        return $items;
    }
}
