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

    /**
     * @param list<string> $names
     */
    public function runUnion(array $names, bool $flag)
    {
        return array_reduce($names, function ($carry, $name) use ($flag) {
            return $flag ? strlen($name) : $name;
        });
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

    /**
     * @param list<string> $names
     */
    public function runUnion(array $names, bool $flag)
    {
        return array_reduce($names, function (int|string|null $carry, string $name) use ($flag) {
            return $flag ? strlen($name) : $name;
        });
    }
}

?>
