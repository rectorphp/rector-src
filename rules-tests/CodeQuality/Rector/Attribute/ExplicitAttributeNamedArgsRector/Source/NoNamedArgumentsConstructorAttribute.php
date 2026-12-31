<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector\Source;

#[\Attribute]
class NoNamedArgumentsConstructorAttribute
{
    /**
     * @no-named-arguments
     */
    public function __construct($methodName, $other = null)
    {
    }
}
