<?php

declare(strict_types=1);

namespace Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Source;

abstract class AbstractStaticDynamicReader
{
    public static function get(string $name): mixed
    {
        return static::$$name;
    }
}
