<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipConstantValue
{
    private int $countryCode;

    private array $defaults;

    public function __construct()
    {
        $this->countryCode = -1;
        $this->defaults = ['scale' => 100];
    }

    public function hasCountry(): bool
    {
        return $this->countryCode !== -1;
    }
}
