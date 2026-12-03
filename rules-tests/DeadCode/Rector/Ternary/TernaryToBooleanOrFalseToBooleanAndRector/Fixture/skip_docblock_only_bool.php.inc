<?php

namespace Rector\Tests\DeadCode\Rector\Ternary\TernaryToBooleanOrFalseToBooleanAndRector\Fixture;

class SkipDocblockOnlyBool
{
    public function go($value)
    {
        return $value ? $this->getBool() : false;
    }

    /**
     * @return bool
     */
    private function getBool()
    {
        return 5;
    }
}
