<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Fixture;

use Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Source\ParentCommand;

final class SkipInstanceofParent extends ParentCommand
{
    private \Closure|ParentCommand $command;

    public function run(): void
    {
        if ($this->command instanceof parent) {
            $this->command->execute();
        }
    }
}
