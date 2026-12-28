<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class SkipIfWithElse
{
    public function run(array $animals)
    {
        $found = null;
        foreach ($animals as $key => $animal) {
            if (str_starts_with($animal, 'c')) {
                $found = $key;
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
        foreach ($animals as $key => $animal) {
            if (str_starts_with($animal, 'c')) {
                $found = $key;
                break;
            } elseif ($animal === 'dog') {
                echo $animal;
            }
        }

        return $found;
    }
}
