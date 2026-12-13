<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\SingleInArrayToCompareRector\Fixture;

final class ExplicitFalse
{
    public function run(string $value)
    {
        $matches = in_array($value, [1], false);
        $differs = ! in_array($value, [1], strict: false);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\SingleInArrayToCompareRector\Fixture;

final class ExplicitFalse
{
    public function run(string $value)
    {
        $matches = $value == 1;
        $differs = $value != 1;
    }
}

?>
