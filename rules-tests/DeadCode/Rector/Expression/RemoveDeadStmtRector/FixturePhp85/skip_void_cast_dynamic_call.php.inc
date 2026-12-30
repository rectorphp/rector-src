<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\FixturePhp85;

final class NoDiscardInvokable
{
    #[\NoDiscard]
    public function __invoke(): int
    {
        return random_int(1, 10);
    }
}

final class SkipVoidCastDynamicCall
{
    public function invokable(NoDiscardInvokable $service): void
    {
        (void) $service();
        (void) $service->__invoke();
    }

    public function union(NoDiscardInvokable|\Closure $service): void
    {
        (void) $service();
    }

    public function arrowFunction(): void
    {
        $closure = #[\NoDiscard] fn (): int => 1;
        (void) $closure();
    }

    public function closure(): void
    {
        $closure = #[\NoDiscard] function (): int {
            return 1;
        };
        (void) $closure();
    }

    public function firstClassCallable(NoDiscardInvokable $service): void
    {
        $callable = $service->__invoke(...);
        (void) $callable();
    }
}
