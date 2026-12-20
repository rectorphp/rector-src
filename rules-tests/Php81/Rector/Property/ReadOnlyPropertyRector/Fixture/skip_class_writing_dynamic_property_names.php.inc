<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipClassWritingDynamicPropertyNames
{
    private array $stack = [];

    private \ArrayObject $parsers;

    public function __construct(\ArrayObject $parsers)
    {
        $this->parsers = $parsers;
    }

    public function parse(): int
    {
        $vars = get_object_vars($this);
        unset($vars['stack']);
        $this->stack[] = $vars;

        $count = count($this->parsers);

        // restores every property, so none of them can be readonly
        foreach (array_pop($this->stack) as $key => $value) {
            $this->$key = $value;
        }

        return $count;
    }
}
