<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class RemoveWithAnotherAttribute
{
    #[\Deprecated]
    private function run(int $unused, string $phase): void
    {
        echo $phase;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class RemoveWithAnotherAttribute
{
    #[\Deprecated]
    private function run(string $phase): void
    {
        echo $phase;
    }
}

?>
