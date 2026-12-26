<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

final class SkipNotAcceptedType
{
    private string $port;

    public function __construct()
    {
        $this->port = 8080;
    }
}
