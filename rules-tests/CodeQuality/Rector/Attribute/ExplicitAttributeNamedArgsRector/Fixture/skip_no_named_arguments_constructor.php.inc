<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Source\NoNamedArgumentsConstructorAttribute;

#[NoNamedArgumentsConstructorAttribute('provideData', 'other')]
class SkipNoNamedArgumentsConstructor
{
}
