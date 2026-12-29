<?php

namespace Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Fixture;

use Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Source\SomeOtherConfigureTrait;
use Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Source\SomeParentCommand;

final class SkipTraitMethodAlias extends SomeParentCommand
{
    use SomeOtherConfigureTrait {
        configureOther as configure;
    }

    protected function configure(): void
    {
        parent::configure();
    }
}
