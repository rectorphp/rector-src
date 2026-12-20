<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipDynamicCallOnUntypedInstance
{
    public function __construct(private array $items)
    {
    }

    public function run(string $methodName): void
    {
        foreach ($this->items as $item) {
            $item->$methodName();
        }
    }

    private function process(): void
    {
    }
}
