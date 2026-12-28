<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

final class SkipVariableValuePassedToCallInCond
{
    public function run(string $param)
    {
        $value = $param;
        if (preg_match('#a#', 'a', $param)) {
            $value = 'on';
        }

        return $value;
    }
}
