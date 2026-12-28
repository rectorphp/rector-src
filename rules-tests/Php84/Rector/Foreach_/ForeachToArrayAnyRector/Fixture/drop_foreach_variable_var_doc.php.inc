<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAnyRector\Fixture;

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = false;
        /** @var string $animal */
        foreach ($animals as $animal) {
            if (str_starts_with($animal, 'c')) {
                $found = true;
                break;
            }
        }

        return $found;
    }

    public function runReturn(array $animals)
    {
        /** @var string $animal */
        foreach ($animals as $animal) {
            if (str_starts_with($animal, 'c')) {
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

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = array_any($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }

    public function runReturn(array $animals)
    {
        return array_any($animals, fn($animal) => str_starts_with($animal, 'c'));
    }
}

?>
