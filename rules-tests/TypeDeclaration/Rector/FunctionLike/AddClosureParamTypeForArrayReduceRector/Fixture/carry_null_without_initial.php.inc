<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeForArrayReduceRector\Fixture;

final class CarryNullWithoutInitial
{
    /**
     * @param list<string> $names
     */
    public function run(array $names): string
    {
        // without an initial value, the carry is null in the first call
        return implode(', ', array_reduce($names, function ($carry, $name) {
            $carry[] = ucfirst($name);

            return $carry;
        }));
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeForArrayReduceRector\Fixture;

final class CarryNullWithoutInitial
{
    /**
     * @param list<string> $names
     */
    public function run(array $names): string
    {
        // without an initial value, the carry is null in the first call
        return implode(', ', array_reduce($names, function (?array $carry, string $name) {
            $carry[] = ucfirst($name);

            return $carry;
        }));
    }
}

?>
