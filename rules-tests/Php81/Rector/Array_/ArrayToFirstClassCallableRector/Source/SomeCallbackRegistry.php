<?php

declare(strict_types=1);

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Source;

final class SomeCallbackRegistry
{
    private array $callbacks = [];

    /**
     * @param callable $callback
     */
    public function register(string $name, $callback): void
    {
        $this->callbacks[$name] = $this->resolveReflectionMethod($callback);
    }

    public function registerCallable(callable $callback): void
    {
        [$object, $method] = $callback;
        $this->callbacks[$method] = $object;
    }

    /**
     * @param callable $callback
     */
    public function call($callback, array $items): void
    {
        $callback($items[0]);
    }

    /**
     * @param callable $callback
     */
    private function resolveReflectionMethod($callback): \ReflectionMethod
    {
        return new \ReflectionMethod($callback[0], $callback[1]);
    }
}
