<?php

declare(strict_types=1);

namespace Rector\Tests\Caching\Detector\Source\Dependency;

final class MethodCallFixture
{
    public function run(CalledClassFixture $calledClassFixture): string
    {
        return $calledClassFixture->get();
    }
}
