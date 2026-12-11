<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class RemoveVarTagOfRemovedVariable
{
    public function run()
    {
        /** @var \stdClass $module */
        $module = $this->getModule('space');

        /** @var \stdClass */
        $another = $this->getModule('user');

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

final class RemoveVarTagOfRemovedVariable
{
    public function run()
    {
        $this->getModule('space');

        $this->getModule('user');

        return 5;
    }

    private function getModule(string $name)
    {
        return new \stdClass();
    }
}

?>
