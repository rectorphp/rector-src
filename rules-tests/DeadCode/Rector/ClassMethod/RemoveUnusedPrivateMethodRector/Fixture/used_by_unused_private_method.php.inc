<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class UsedByUnusedPrivateMethod
{
    private function title(): string
    {
        return 'Report';
    }

    private function formatTitle(): string
    {
        return strtoupper($this->title());
    }

    public function render(string $name): string
    {
        return $name;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class UsedByUnusedPrivateMethod
{
    public function render(string $name): string
    {
        return $name;
    }
}

?>
