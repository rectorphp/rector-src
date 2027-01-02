<?php

declare(strict_types=1);

namespace Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Source;

abstract class AbstractDynamicReader
{
    public function get(string $name): mixed
    {
        return $this->{$name};
    }
}
