<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class NamedArg
{
    public function run(array $names)
    {
        return array_filter(callback: fn (string $name) => preg_match('#^a#', $name), array: $names);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class NamedArg
{
    public function run(array $names)
    {
        return array_filter(callback: fn (string $name) => preg_match('#^a#', $name) === 1, array: $names);
    }
}

?>
