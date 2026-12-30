<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class SkipAssignNoDiscardDynamicCall
{
    #[\NoDiscard]
    public function __invoke(): int
    {
        return random_int(1, 10);
    }

    public function invokable(self $service): void
    {
        $unused = $service();
    }

    public function closure(): void
    {
        $closure = #[\NoDiscard] fn (): int => 1;
        $unused = $closure();
    }
}
