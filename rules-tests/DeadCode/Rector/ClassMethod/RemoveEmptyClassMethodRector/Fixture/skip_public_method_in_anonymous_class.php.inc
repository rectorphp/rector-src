<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

final class SkipPublicMethodInAnonymousClass
{
    public function run()
    {
        $nonCrudController = new class {
            public function index(): void
            {
            }
        };

        return [$nonCrudController, 'index'];
    }
}
