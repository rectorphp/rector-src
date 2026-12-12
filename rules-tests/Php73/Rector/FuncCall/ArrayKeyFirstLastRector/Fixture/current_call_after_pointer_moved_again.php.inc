<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class CurrentCallAfterPointerMovedAgain
{
    public function run(array $pricesByDate)
    {
        end($pricesByDate);
        $date = key($pricesByDate);

        reset($pricesByDate);
        $firstPrice = current($pricesByDate);

        return [$date, $firstPrice];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class CurrentCallAfterPointerMovedAgain
{
    public function run(array $pricesByDate)
    {
        $date = array_key_last($pricesByDate);

        reset($pricesByDate);
        $firstPrice = current($pricesByDate);

        return [$date, $firstPrice];
    }
}

?>
