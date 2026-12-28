<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipCompared
{
    public function run($previousHandler, array $handlers)
    {
        if ($previousHandler !== [$this, 'handle']) {
            return true;
        }

        if ([$this, 'handle'] == $previousHandler) {
            return true;
        }

        if (array_search([$this, 'handle'], $handlers, true) !== false) {
            return true;
        }

        return in_array([$this, 'handle'], $handlers, true);
    }

    public function handle()
    {
    }
}
