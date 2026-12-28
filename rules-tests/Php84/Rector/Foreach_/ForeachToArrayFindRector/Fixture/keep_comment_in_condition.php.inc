<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        $found = null;
        foreach ($animals as $animal) {
            if (
                // in condition
                str_starts_with($animal, 'c')
            ) {
                $found = $animal;
                break;
            }
        }

        return $found;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        // in condition
        $found = array_find($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }
}

?>
