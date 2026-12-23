<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class SkipDefaultInTheMiddleWithCallAfter
{
    public function run(int $value): string
    {
        switch ($value) {
            case 3:
                return 'a';
            case 1:
                return 'c';
            default:
                return 'a';
            case $this->resolve():
                return 'c';
        }
    }

    private function resolve(): int
    {
        return 0;
    }
}
