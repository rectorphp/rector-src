<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class SkipEmptyCaseAboveWithCall
{
    public function run(int $value): string
    {
        switch ($value) {
            case $this->resolve():
            case 1:
                return 'a';
            case 2:
                return 'b';
            default:
                return 'a';
        }
    }

    private function resolve(): int
    {
        return 2;
    }
}
