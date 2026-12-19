<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class RepeatedDynamicKey
{
    public function run(string $name, array $lines)
    {
        return [
            $name => 'A',
            $name => 'B',
            $name => 'C',
        ];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class RepeatedDynamicKey
{
    public function run(string $name, array $lines)
    {
        return [
            $name => 'C',
        ];
    }
}

?>
