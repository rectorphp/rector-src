<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

final class SkipCreatedWithoutConstructor
{
    private ?string $decompressed = null;

    public function __construct(string $data)
    {
        $this->decompressed = $data;
    }

    public static function load(): self
    {
        $reflectionClass = new \ReflectionClass(self::class);

        return $reflectionClass->newInstanceWithoutConstructor();
    }

    public function isLoaded(): bool
    {
        return $this->decompressed !== null;
    }
}
