<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class TypedArrowFunction
{
    public function run(array $names)
    {
        return array_filter($names, static fn (string $name): int|false => preg_match('#^a#', $name));
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class TypedArrowFunction
{
    public function run(array $names)
    {
        return array_filter($names, static fn (string $name): bool => preg_match('#^a#', $name) === 1);
    }
}

?>
