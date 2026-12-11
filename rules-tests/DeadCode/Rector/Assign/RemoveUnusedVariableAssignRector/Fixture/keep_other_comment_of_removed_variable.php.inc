<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class KeepOtherCommentOfRemovedVariable
{
    public function run()
    {
        // load the module first
        $module = $this->getModule('space');

        /** @var \stdClass $other */
        $module = $this->getModule('user');

        return 5;
    }

    private function getModule(string $name)
    {
        return new \stdClass();
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class KeepOtherCommentOfRemovedVariable
{
    public function run()
    {
        // load the module first
        $this->getModule('space');

        /** @var \stdClass $other */
        $this->getModule('user');

        return 5;
    }

    private function getModule(string $name)
    {
        return new \stdClass();
    }
}

?>
