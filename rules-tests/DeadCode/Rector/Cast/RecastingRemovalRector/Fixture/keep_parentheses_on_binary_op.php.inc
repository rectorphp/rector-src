<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class KeepParenthesesOnBinaryOp
{
    public function run(int $bits, int $a, int $b, bool $flag): void
    {
        $filter = (int) (1 << $bits) - 1;
        $product = (int) ($a + $b) * 2;
        $value = (int) ($flag ? $a : $b) + 1;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class KeepParenthesesOnBinaryOp
{
    public function run(int $bits, int $a, int $b, bool $flag): void
    {
        $filter = (1 << $bits) - 1;
        $product = ($a + $b) * 2;
        $value = ($flag ? $a : $b) + 1;
    }
}

?>
