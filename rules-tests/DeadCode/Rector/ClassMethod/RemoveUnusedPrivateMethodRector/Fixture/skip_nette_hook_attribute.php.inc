<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

use Nette\DI\Attributes\Hook;
use Nette\DI\Phase;

final class SkipNetteHookAttribute
{
    #[Hook(Phase::Discover)]
    private function discoverServices(): void
    {
    }
}
