<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class SkipValueUsedAfterBlock
{
    public function run(array $animals, bool $print)
    {
        $animal = null;
        if ($print) {
            $found = false;
            foreach ($animals as $animal) {
                if (str_starts_with($animal, 'c')) {
                    $found = true;
                    break;
                }
            }

            echo $found;
        }

        return $animal;
    }
}
