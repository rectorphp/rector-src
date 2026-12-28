<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class KeepComments
{
    public function run(array $animals)
    {
        // look for a cat
        foreach ($animals as $animal) {
            // starts with "c"
            if (! str_starts_with($animal, 'c')) {
                return false;
            }
        }

        // nothing found
        return true;
    }

    public function runAssign(array $animals)
    {
        // not known yet
        $found = true;
        // look for a cat
        foreach ($animals as $animal) {
            if (! str_starts_with($animal, 'c')) {
                // it is a cat
                $found = false;
                break;
            }
        }

        return $found;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class KeepComments
{
    public function run(array $animals)
    {
        // look for a cat
        // starts with "c"
        // nothing found
        return array_all($animals, fn($animal) => str_starts_with($animal, 'c'));
    }

    public function runAssign(array $animals)
    {
        // not known yet
        // look for a cat
        // it is a cat
        $found = array_all($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }
}

?>
