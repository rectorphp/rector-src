<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class RemoveWithAnotherAttribute
{
    #[\Deprecated]
    private function run(): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class RemoveWithAnotherAttribute
{
}

?>
