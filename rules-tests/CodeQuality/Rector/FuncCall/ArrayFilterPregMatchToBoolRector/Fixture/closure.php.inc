<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class ClosureCallback
{
    public function run(array $names)
    {
        return array_filter($names, function (string $name): int {
            return preg_match('#^a#', $name);
        }, ARRAY_FILTER_USE_KEY);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayFilterPregMatchToBoolRector\Fixture;

final class ClosureCallback
{
    public function run(array $names)
    {
        return array_filter($names, function (string $name): bool {
            return preg_match('#^a#', $name) === 1;
        }, ARRAY_FILTER_USE_KEY);
    }
}

?>
