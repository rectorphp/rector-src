<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class SkipDuplicatedCaseValue
{
    public function run(int $value): string
    {
        switch ($value) {
            case 2:
                return 'b';
            case 3:
                return 'c';
            case 3:
                return 'b';
        }

        return 'end';
    }
}
