<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class UntypedArrowFunction
{
    public function run(array $names)
    {
        return array_filter($names, static fn (string $name) => preg_match('#^a#', $name));
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class UntypedArrowFunction
{
    public function run(array $names)
    {
        return array_filter($names, static fn (string $name) => preg_match('#^a#', $name) === 1);
    }
}

?>
