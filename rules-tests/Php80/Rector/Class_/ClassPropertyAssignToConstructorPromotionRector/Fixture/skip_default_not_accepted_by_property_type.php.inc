<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipDefaultNotAcceptedByPropertyType
{
    private string $name;

    private string $port;

    private array $options;

    private string $label;

    public function __construct(string $name = null, $port = 8080, $options = null, ?string $label = null)
    {
        $this->name = $name;
        $this->port = $port;
        $this->options = $options;
        $this->label = $label;
    }
}
