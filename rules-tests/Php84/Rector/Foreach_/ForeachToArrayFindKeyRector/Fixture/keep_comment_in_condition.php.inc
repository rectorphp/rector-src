<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        $found = null;
        foreach ($animals as $key => $animal) {
            if (
                // in condition
                str_starts_with($animal, 'c')
            ) {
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

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        // in condition
        $found = array_find_key($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }
}

?>
