<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

final class SkipArgOfDynamicCall
{
    private $callback;

    private array $callbacks = [];

    public function nullsafeMethodCall(?object $node, string $methodName): void
    {
        $visitDeeper = true;
        $node?->$methodName($visitDeeper);

        if ($visitDeeper) {
            echo 'deeper';
        }
    }

    public function funcCall(callable $callback, object $node): void
    {
        $visitDeeper = true;
        $callback($node, $visitDeeper);

        if ($visitDeeper) {
            echo 'deeper';
        }
    }

    public function propertyFuncCall(object $node, string $name): void
    {
        $visitDeeper = true;
        ($this->callback)($node, $visitDeeper);
        $this->callbacks[$name]($node, $visitDeeper);

        if ($visitDeeper) {
            echo 'deeper';
        }
    }

    public function new(string $className): void
    {
        $visitDeeper = true;
        new $className($visitDeeper);

        if ($visitDeeper) {
            echo 'deeper';
        }
    }
}
