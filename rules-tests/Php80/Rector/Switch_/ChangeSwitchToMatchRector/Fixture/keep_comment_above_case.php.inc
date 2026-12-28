<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepCommentAboveCase
{
    public function run(int $value)
    {
        switch ($value) {
            // the smallest one
            case 100:
                return 1000;
            // two values
            case 200:
            // with the same result
            case 201:
                // in body
                return 2000;
            // everything else
            default:
                return 3000;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepCommentAboveCase
{
    public function run(int $value)
    {
        return match ($value) {
            // the smallest one
            100 => 1000,
            // two values
            // with the same result
            // in body
            200, 201 => 2000,
            // everything else
            default => 3000,
        };
    }
}

?>
