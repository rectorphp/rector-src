<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class SkipNestedSideEffect
{
    public function nestedAssign(array $row)
    {
        $date = $year = $month = null;
        $date = str_pad($row['date'], 6, '0', STR_PAD_LEFT);

        if ($date !== '000000') {
            $year = substr($date, 0, 4);
            $month = substr($date, 4, 2);
        }

        return [$year, $month];
    }

    public function nestedCall($file)
    {
        // skip the header
        $line = trim(fgets($file));
        $line = trim(fgets($file));

        return $line;
    }

    public function castedCall(array $parts)
    {
        $version = (int) array_shift($parts);
        $version = 5;

        return [$version, $parts];
    }
}
