<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\BooleanNotIdenticalToNotIdenticalRector\Fixture;

final class SkipDocblockOnlyBoolIdentical
{
    /**
     * @param bool $a
     * @param bool $b
     */
    public function run($a, $b)
    {
        return ! ($a === $b);
    }
}
