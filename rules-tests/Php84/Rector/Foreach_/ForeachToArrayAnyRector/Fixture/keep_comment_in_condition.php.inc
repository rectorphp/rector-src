<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        $found = false;
        foreach ($animals as $animal) {
            if (
                // in condition
                str_starts_with($animal, 'c')
            ) {
                $found = true;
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
                str_starts_with($animal, 'c')
            ) {
                return true;
            }
        }

        return false;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class KeepCommentInCondition
{
    public function run(array $animals)
    {
        // in condition
        $found = array_any($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }

    public function runReturn(array $animals)
    {
        // in condition
        return array_any($animals, fn($animal) => str_starts_with($animal, 'c'));
    }
}

?>
