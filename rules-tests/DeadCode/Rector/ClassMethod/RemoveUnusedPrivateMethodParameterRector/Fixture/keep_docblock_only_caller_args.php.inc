<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class KeepDocblockOnlyCallerArgs
{
    /**
     * @param KeepDocblockOnlyCallerArgs $other
     */
    public function go($other)
    {
        $this->run(1, 2);
        $other->run(1, 2);
    }

    private function run($a, $unused)
    {
        echo $a;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class KeepDocblockOnlyCallerArgs
{
    /**
     * @param KeepDocblockOnlyCallerArgs $other
     */
    public function go($other)
    {
        $this->run(1);
        $other->run(1, 2);
    }

    private function run($a)
    {
        echo $a;
    }
}

?>
