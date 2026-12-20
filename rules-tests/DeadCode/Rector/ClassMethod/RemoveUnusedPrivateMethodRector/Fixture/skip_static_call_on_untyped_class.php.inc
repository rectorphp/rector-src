<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipStaticCallOnUntypedClass
{
    public function __construct(private array $classes)
    {
    }

    public function run(): void
    {
        foreach ($this->classes as $class) {
            $class::create();
        }
    }

    private static function create(): void
    {
    }
}
