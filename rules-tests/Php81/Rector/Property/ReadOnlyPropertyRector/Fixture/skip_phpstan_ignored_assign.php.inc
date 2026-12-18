<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

use stdClass;

final class SkipPhpstanIgnoredAssign
{
    /** @var object{scale: int}&stdClass */
    private stdClass $settings;

    /** @var object{scale: int}&stdClass */
    private stdClass $nextSettings;

    public function __construct(stdClass $settings)
    {
        // @phpstan-ignore assign.propertyType
        $this->settings = $settings;

        $this->nextSettings = $settings; // @phpstan-ignore assign.propertyType
    }

    public function getScale(): int
    {
        return $this->settings->scale + $this->nextSettings->scale;
    }
}
