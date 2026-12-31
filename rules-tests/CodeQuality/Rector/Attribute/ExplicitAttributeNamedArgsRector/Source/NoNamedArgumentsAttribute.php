<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Source;

/**
 * @no-named-arguments
 */
#[\Attribute]
class NoNamedArgumentsAttribute
{
    public function __construct($methodName, $other = null)
    {
    }
}
