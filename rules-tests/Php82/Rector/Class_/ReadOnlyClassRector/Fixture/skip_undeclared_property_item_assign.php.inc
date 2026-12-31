<?php

namespace Rector\Tests\Php82\Rector\Class_\ReadOnlyClassRector\Fixture;

final class SkipUndeclaredPropertyItemAssign
{
    public function __construct(private readonly string $name)
    {
        $this->names[] = $name;
    }
}
