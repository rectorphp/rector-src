<?php

declare(strict_types=1);

namespace Rector\Tests\Caching\Detector\Source\Dependency;

final class CalledClassFixture extends ParentClassFixture
{
    public function get(): string
    {
        return 'value';
    }
}
