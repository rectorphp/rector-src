<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        $found = true;
        foreach ($animals as $animal) {
            if (
                // in condition
                ! str_starts_with($animal, 'c')
            ) {
                $found = false;
                break;
            }
        }

        return $found;
    }

    public function runReturn(array $animals)
    {
        foreach ($animals as $animal) {
            if (
                // in condition
                ! str_starts_with($animal, 'c')
            ) {
                return false;
            }
        }

        return true;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        // in condition
        $found = array_all($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }

    public function runReturn(array $animals)
    {
        // in condition
        return array_all($animals, fn($animal) => str_starts_with($animal, 'c'));
    }
}

?>
