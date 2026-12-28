<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Source;

trait SomeConfigureTrait
{
    protected function configure(): void
    {
        echo 'from trait';
    }
}
