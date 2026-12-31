<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector\Fixture;

final class SkipStaticProperty
{
    private static $result;

    public function __construct(?array $result) {
        self::$result = $result;
    }

    public function getResult(): ?array
    {
        return self::$result;
    }
}
