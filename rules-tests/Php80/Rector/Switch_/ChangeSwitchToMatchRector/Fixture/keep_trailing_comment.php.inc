<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepTrailingComment
{
    public function run(int $value)
    {
        switch ($value) {
            case 100:
                return 1000; // one thousand
            // above the second
            case 200:
                return 2000; // two thousand
            default:
                return 3000;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepTrailingComment
{
    public function run(int $value)
    {
        return match ($value) {
            // one thousand
            100 => 1000,
            // above the second
            // two thousand
            200 => 2000,
            default => 3000,
        };
    }
}

?>
