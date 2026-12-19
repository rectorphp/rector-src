<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class SkipDestructuring
{
    public function run(bool $condition, string $value)
    {
        [$a, $b] = $direct = explode(',', $value);
        [$c, $d] = $nested = $condition ? explode(',', $value) : [];
        list($e, $f) = $listed = $condition ? explode(',', $value) : [];
        $first = [$g, $h] = explode(',', $value);
    }
}
