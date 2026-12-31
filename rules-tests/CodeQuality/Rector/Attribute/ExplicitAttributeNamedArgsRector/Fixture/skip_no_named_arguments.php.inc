<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Source\NoNamedArgumentsAttribute;

#[NoNamedArgumentsAttribute('provideData', 'other')]
class SkipNoNamedArguments
{
}
