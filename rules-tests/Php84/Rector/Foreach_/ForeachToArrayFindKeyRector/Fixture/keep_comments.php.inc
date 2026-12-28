<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class KeepComments
{
    public function run(array $animals)
    {
        // not known yet
        $found = null;
        // look for a cat
        foreach ($animals as $key => $animal) {
            // starts with "c"
            if (str_starts_with($animal, 'c')) {
                $found = $key;
                break;
            }
        }

        return $found;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class KeepComments
{
    public function run(array $animals)
    {
        // not known yet
        // look for a cat
        // starts with "c"
        $found = array_find_key($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }
}

?>
