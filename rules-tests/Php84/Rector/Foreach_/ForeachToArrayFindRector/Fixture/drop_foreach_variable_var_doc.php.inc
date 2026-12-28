<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = null;
        /** @var string $animal */
        foreach ($animals as $animal) {
            if (str_starts_with($animal, 'c')) {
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

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = array_find($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }
}

?>
