<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Source;

trait SomeOtherConfigureTrait
{
    protected function configureOther(): void
    {
        echo 'from trait';
    }
}
