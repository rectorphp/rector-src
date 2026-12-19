<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class ConstantValueOverSideEffect
{
    public function run(string $name, array $lines)
    {
        return [
            'a' => 1,
            'b' => array_shift($lines),
            'a' => 2,
        ];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class ConstantValueOverSideEffect
{
    public function run(string $name, array $lines)
    {
        return [
            'a' => 2,
            'b' => array_shift($lines),
        ];
    }
}

?>
