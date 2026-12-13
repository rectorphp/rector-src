<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

final class SkipMagicSetInReadOnlyClass
{
    private array $values = ['host' => 'localhost'];

    public function __get(string $name)
    {
        return $this->values[$name] ?? null;
    }

    public function __set(string $name, $value)
    {
    }
}
