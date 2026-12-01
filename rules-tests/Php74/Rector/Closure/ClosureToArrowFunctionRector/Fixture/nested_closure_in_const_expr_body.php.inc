<?php

namespace Rector\Tests\Php74\Rector\Closure\ClosureToArrowFunctionRector\Fixture;

final class NestedClosureInConstExprBody
{
    public const \Closure DISPATCH = static function (array $items): array {
        $result = array_map(function ($item) {
            return $item * 2;
        }, $items);

        return $result;
    };
}

?>
-----
<?php

namespace Rector\Tests\Php74\Rector\Closure\ClosureToArrowFunctionRector\Fixture;

final class NestedClosureInConstExprBody
{
    public const \Closure DISPATCH = static function (array $items): array {
        $result = array_map(fn($item) => $item * 2, $items);

        return $result;
    };
}

?>
