<?php

declare(strict_types=1);

namespace Rector\Tests\Caching\Detector\Source\Dependency;

final class StringableFixture implements \Stringable
{
    public function __toString(): string
    {
        return '';
    }
}
