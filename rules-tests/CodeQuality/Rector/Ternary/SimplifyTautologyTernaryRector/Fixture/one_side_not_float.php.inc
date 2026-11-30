<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\SimplifyTautologyTernaryRector\Fixture;

final class OneSideNotFloat
{
    public function run(mixed $value, int|float $number)
    {
        $first = $value === 0 ? 0 : $value;
        $second = $number !== 0 ? $number : 0;
        $third = 'zero' === $value ? 'zero' : $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\SimplifyTautologyTernaryRector\Fixture;

final class OneSideNotFloat
{
    public function run(mixed $value, int|float $number)
    {
        $first = $value;
        $second = $number;
        $third = $value;
    }
}

?>
