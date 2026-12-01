<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class RemoveRedundantParentheses
{
    public function run(int $a, int $b): void
    {
        $x = (int) ($a + $b);
        $y = (int) ($a);
        $z = foo((int) ($a * $b));
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class RemoveRedundantParentheses
{
    public function run(int $a, int $b): void
    {
        $x = $a + $b;
        $y = $a;
        $z = foo($a * $b);
    }
}

?>
