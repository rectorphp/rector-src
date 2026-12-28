<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector\Fixture;

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = null;
        /** @var string $animal */
        foreach ($animals as $key => $animal) {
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

final class DropForeachVariableVarDoc
{
    public function run(array $animals)
    {
        $found = array_find_key($animals, fn($animal) => str_starts_with($animal, 'c'));
        return $found;
    }
}

?>
