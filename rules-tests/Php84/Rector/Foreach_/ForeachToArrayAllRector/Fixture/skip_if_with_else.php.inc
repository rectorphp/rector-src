<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class SkipIfWithElse
{
    public function run(array $animals)
    {
        $found = true;
        foreach ($animals as $animal) {
            if (! str_starts_with($animal, 'c')) {
                $found = false;
                break;
            } else {
                echo $animal;
            }
        }

        return $found;
    }

    public function runReturn(array $animals)
    {
        foreach ($animals as $animal) {
            if (! str_starts_with($animal, 'c')) {
                return false;
            } elseif ($animal === 'dog') {
                echo $animal;
            }
        }

        return true;
    }
}
