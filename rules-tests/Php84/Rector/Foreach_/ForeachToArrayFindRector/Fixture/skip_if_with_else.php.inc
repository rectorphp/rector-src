<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class SkipIfWithElse
{
    public function run(array $animals)
    {
        $found = null;
        foreach ($animals as $animal) {
            if (str_starts_with($animal, 'c')) {
                $found = $animal;
                break;
            } else {
                echo $animal;
            }
        }

        return $found;
    }

    public function runElseif(array $animals)
    {
        $found = null;
        foreach ($animals as $animal) {
            if (str_starts_with($animal, 'c')) {
                $found = $animal;
                break;
            } elseif ($animal === 'dog') {
                echo $animal;
            }
        }

        return $found;
    }
}
