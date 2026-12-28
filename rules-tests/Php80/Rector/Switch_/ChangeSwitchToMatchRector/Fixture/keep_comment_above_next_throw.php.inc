<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepCommentAboveNextThrow
{
    public function run(int $value)
    {
        switch ($value) {
            case 100:
                return 1000;
            case 200:
                return 2000;
        }

        // no other value is allowed
        throw new \InvalidArgumentException();
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class KeepCommentAboveNextThrow
{
    public function run(int $value)
    {
        return match ($value) {
            100 => 1000,
            200 => 2000,
            // no other value is allowed
            default => throw new \InvalidArgumentException(),
        };
    }
}

?>
