<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Fixture;

use Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Source\ParentCommand;

final class InstanceofParent extends ParentCommand
{
    private ParentCommand $command;

    public function run(): void
    {
        if ($this->command instanceof parent) {
            $this->command->execute();
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Fixture;

use Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Source\ParentCommand;

final class InstanceofParent extends ParentCommand
{
    private ParentCommand $command;

    public function run(): void
    {
        $this->command->execute();
    }
}

?>
