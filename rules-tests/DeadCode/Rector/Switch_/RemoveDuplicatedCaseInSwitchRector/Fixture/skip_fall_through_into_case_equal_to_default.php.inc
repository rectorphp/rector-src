<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class SkipFallThroughIntoCaseEqualToDefault
{
    public function run(int $severity): string
    {
        switch ($severity) {
            case E_ERROR:
                $this->log();
            case E_USER_ERROR:
                return 'error';
            case E_NOTICE:
                return 'info';
            default:
                return 'error';
        }
    }

    private function log(): void
    {
    }
}
