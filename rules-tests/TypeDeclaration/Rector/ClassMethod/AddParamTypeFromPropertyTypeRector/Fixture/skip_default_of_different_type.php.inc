<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeFromPropertyTypeRector\Fixture;

final class SkipDefaultOfDifferentType
{
    private array $options;

    private string $port;

    private string $name;

    public function setOptions($options = false)
    {
        $this->options = $options;
    }

    public function setPort($port = 8080)
    {
        $this->port = $port;
    }

    public function setName($name = null)
    {
        $this->name = $name;
    }
}
