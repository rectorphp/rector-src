<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class KeepMergedCaseWithCallAboveDefault
{
    public function run(int $value): string
    {
        switch ($value) {
            case 0:
                return 'b';
            case $this->resolve():
                return 'b';
            case 2:
                return 'a';
            default:
                return 'b';
        }
    }

    private function resolve(): int
    {
        return 2;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class KeepMergedCaseWithCallAboveDefault
{
    public function run(int $value): string
    {
        switch ($value) {
            case 0:
            case $this->resolve():
                return 'b';
            case 2:
                return 'a';
            default:
                return 'b';
        }
    }

    private function resolve(): int
    {
        return 2;
    }
}

?>
