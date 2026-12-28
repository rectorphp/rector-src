<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Fixture;

use Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Source\ChildCommand;
use Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Source\ParentCommand;

final class SkipInstanceofParentOfGrandparentType extends ChildCommand
{
    private ParentCommand $command;

    public function run(): void
    {
        if ($this->command instanceof parent) {
            $this->command->execute();
        }
    }
}
