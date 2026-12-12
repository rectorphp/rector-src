<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class CurrentCallOnOtherArray
{
    public function run(array $pricesByDate, array $labels)
    {
        end($pricesByDate);
        $date = key($pricesByDate);
        $label = current($labels);

        return [$date, $label];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php73\Rector\FuncCall\ArrayKeyFirstLastRector\Fixture;

final class CurrentCallOnOtherArray
{
    public function run(array $pricesByDate, array $labels)
    {
        $date = array_key_last($pricesByDate);
        $label = current($labels);

        return [$date, $label];
    }
}

?>
