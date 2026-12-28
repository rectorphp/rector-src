<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = true;
        /** @var string $animal */
        foreach ($animals as $animal) {
            if (! str_starts_with($animal, 'c')) {
                $found = false;
                break;
            }
        }

        return $found;
    }

    public function runReturn(array $animals)
    {
        /** @var string $animal */
        foreach ($animals as $animal) {
            if (! str_starts_with($animal, 'c')) {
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

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = array_all($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }

    public function runReturn(array $animals)
    {
        return array_all($animals, fn($animal) => str_starts_with($animal, 'c'));
    }
}

?>
