<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepCommentAboveCaseGroupedWithMiddleDefault
{
    public function run(int $value)
    {
        switch ($value) {
            case 100:
                return 1000;
            // same as default
            case 200:
            // everything else
            default:
                return 3000; // three thousand
            // the last one
            case 300:
                return 4000;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepCommentAboveCaseGroupedWithMiddleDefault
{
    public function run(int $value)
    {
        return match ($value) {
            100 => 1000,
            // the last one
            300 => 4000,
            // same as default
            // everything else
            // three thousand
            default => 3000,
        };
    }
}

?>
