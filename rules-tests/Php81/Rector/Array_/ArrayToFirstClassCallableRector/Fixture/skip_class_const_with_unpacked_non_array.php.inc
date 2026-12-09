<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipClassConstWithUnpackedNonArray
{
    public const HANDLERS = [...\Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Source\UnknownClass::ITEMS];

    public function run()
    {
        return [self::HANDLERS, 'handle'];
    }
}
