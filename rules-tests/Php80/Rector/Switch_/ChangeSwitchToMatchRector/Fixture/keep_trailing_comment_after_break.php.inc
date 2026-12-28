<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepTrailingCommentAfterBreak
{
    public function run(int $value)
    {
        switch ($value) {
            case 100:
                $result = 1000;
                break; // one thousand
            case 200:
                $result = 2000;
                break;
            default:
                $result = 3000;
        }

        return $result;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepTrailingCommentAfterBreak
{
    public function run(int $value)
    {
        $result = match ($value) {
            // one thousand
            100 => 1000,
            200 => 2000,
            default => 3000,
        };

        return $result;
    }
}

?>
