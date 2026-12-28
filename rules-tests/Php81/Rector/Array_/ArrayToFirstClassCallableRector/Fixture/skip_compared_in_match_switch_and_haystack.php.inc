<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipComparedInMatchSwitchAndHaystack
{
    public function run($previousHandler)
    {
        switch ($previousHandler) {
            case [$this, 'handle']:
                return true;
        }

        if (in_array($previousHandler, [[$this, 'handle'], [$this, 'other']], true)) {
            return true;
        }

        return match ($previousHandler) {
            [$this, 'handle'], [$this, 'other'] => true,
            default => false,
        };
    }

    public function handle()
    {
    }

    public function other()
    {
    }
}
