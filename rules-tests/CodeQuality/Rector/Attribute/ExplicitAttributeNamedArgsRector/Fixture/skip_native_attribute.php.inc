<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Fixture;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final class SkipNativeAttribute
{
    #[\NoDiscard('use the result')]
    public function run(): int
    {
        return 1;
    }

    #[\Deprecated('use run() instead', '2.0')]
    public function old(): void
    {
    }
}
