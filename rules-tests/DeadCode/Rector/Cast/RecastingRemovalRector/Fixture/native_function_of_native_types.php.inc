<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class NativeFunctionOfNativeTypes
{
    public function run(int $first, int $second, string $text)
    {
        $max = (int) max($first, $second);

        $names = ['a', $text];

        return (string) end($names);
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class NativeFunctionOfNativeTypes
{
    public function run(int $first, int $second, string $text)
    {
        $max = max($first, $second);

        $names = ['a', $text];

        return end($names);
    }
}

?>
