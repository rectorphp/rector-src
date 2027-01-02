<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final class SkipPublicMethodWithAttribute
{
    #[AsEventListener]
    public function onKernelRequest()
    {
    }
}
