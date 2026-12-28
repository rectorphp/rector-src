<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

use Nette\DI\Attributes\Hook;
use Nette\DI\ContainerBuilder;
use Nette\DI\Phase;

final class SkipNetteHookAttribute
{
    #[Hook(Phase::Discover)]
    private function discoverServices(ContainerBuilder $containerBuilder, string $phase): void
    {
        echo $phase;
    }
}
