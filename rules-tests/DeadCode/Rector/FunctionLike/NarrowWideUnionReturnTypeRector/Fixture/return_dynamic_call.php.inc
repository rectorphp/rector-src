<?php

namespace Rector\Tests\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector\Fixture;

final class ReturnDynamicCall
{
    public function run(string $value): string|int
    {
        $replacer = function (string $value): string {
            return $value;
        };

        return $replacer($value);
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector\Fixture;

final class ReturnDynamicCall
{
    public function run(string $value): string
    {
        $replacer = function (string $value): string {
            return $value;
        };

        return $replacer($value);
    }
}

?>
